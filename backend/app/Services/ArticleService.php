<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Enums\EditorialActionType;
use App\Exceptions\WorkflowException;
use App\Models\Article;
use App\Models\ArticleVersion;
use App\Models\EditorialAction;
use App\Models\User;
use App\Support\PressGuardTypes;
use App\Support\ReferenceUrl;
use Illuminate\Support\Facades\DB;

/**
 * Transitions d'article : la seule porte d'écriture du statut.
 *
 * `Workflow` dit ce qui est permis (classe pure) ; ce service l'exécute dans
 * une transaction, verrouille la ligne, écrit la version du jalon et le
 * journal éditorial. Aucun contrôleur ne doit écrire `articles.status` :
 * c'est la condition pour que `editorial_actions` reste complet.
 */
final class ArticleService
{
    public function __construct(private readonly WorkflowNotifier $notifier) {}

    /**
     * Applique une action du workflow et renvoie l'article à jour.
     *
     * La transition est écrite dans une transaction ; les courriels partent
     * ensuite seulement, une fois le statut réellement enregistré.
     *
     * @throws WorkflowException refus du workflow ou garde de publication
     */
    public function transition(
        Article $article,
        string $action,
        User $actor,
        ?string $comment = null,
    ): Article {
        $updated = DB::transaction(function () use ($article, $action, $actor, $comment): Article {
            /** @var Article $fresh */
            $fresh = Article::query()->lockForUpdate()->findOrFail($article->getKey());

            $from = $fresh->status;

            $to = Workflow::assertTransition([
                'action' => $action,
                'actorRole' => $actor->role,
                'actorId' => (string) $actor->getKey(),
                'authorId' => (string) $fresh->author_id,
                'status' => $from,
                'comment' => $comment,
                'allowSelfReview' => (bool) config('ivoirepedia.allow_self_review', true),
            ]);

            if ($to === ArticleStatus::PUBLISHED && $from !== ArticleStatus::PUBLISHED) {
                $this->assertPublishable($fresh);
            }

            $fresh->status = $to;

            if ($to === ArticleStatus::PUBLISHED && $fresh->published_at === null) {
                $fresh->published_at = now();
            }

            if ($to === ArticleStatus::DELETED) {
                $fresh->deleted_at = now();
            }

            $fresh->lock_version = (int) $fresh->lock_version + 1;
            $fresh->save();

            // ADR-005 : un jalon (soumission, publication) crée une version ;
            // une sauvegarde automatique, non.
            if (in_array($action, ['submit', 'publish'], true)) {
                $this->snapshot($fresh, $actor, Workflow::label($action));
            }

            EditorialAction::create([
                'article_id' => $fresh->getKey(),
                'actor_id' => $actor->getKey(),
                'type' => EditorialActionType::forAction($action),
                'from_status' => $from,
                'to_status' => $to,
                'comment' => $comment !== null && trim($comment) !== '' ? trim($comment) : null,
            ]);

            return $fresh->refresh();
        });

        // Après le commit : un courriel annonce un fait accompli. `WorkflowNotifier`
        // avale ses propres erreurs — un SMTP muet ne défait pas la transition.
        $this->notifier->notify($updated, $action, $actor, $comment);

        return $updated;
    }

    /**
     * Garde de publication : on ne publie pas un article sans source, ni une
     * image sans texte alternatif (ENF-UX-04).
     *
     * @throws WorkflowException
     */
    public function assertPublishable(Article $article): void
    {
        if (trim((string) $article->title) === '' || trim((string) $article->summary) === '') {
            throw new WorkflowException(
                'INCOMPLETE',
                'Renseignez le titre et le résumé avant de publier.',
            );
        }

        if ($article->references()->count() === 0) {
            throw new WorkflowException(
                'SOURCES_REQUIRED',
                'Un article publié doit citer au moins une source.',
            );
        }

        if ($article->cover_image_url !== null && trim((string) $article->cover_image_alt) === '') {
            throw new WorkflowException(
                'ALT_REQUIRED',
                "L'image de couverture doit avoir un texte alternatif.",
            );
        }

        if ($this->pressGuardApplies($article)) {
            $this->assertPressCoverage($article);
        }

        if ((bool) config('press.guard_precise_pages', false)) {
            $this->assertPrecisePages($article);
        }
    }

    /**
     * La garde de presse s'applique-t-elle à cet article ?
     *
     * `guard_publication` reste l'interrupteur général ; `guard_types` limite
     * la garde aux types déjà couverts pendant la campagne (séance 160). Une
     * liste vide garde tous les types, comme avant l'ajout de la clé.
     */
    private function pressGuardApplies(Article $article): bool
    {
        $types = config('press.guard_types', []);

        if (! is_array($types)) {
            throw new WorkflowException(
                'PRESS_GUARD_CONFIG',
                sprintf(
                    'press.guard_types doit être une liste de types d’article (%s).',
                    implode(', ', PressGuardTypes::known()),
                ),
            );
        }

        PressGuardTypes::assertValid($types);

        if (! (bool) config('press.guard_publication', false)) {
            return false;
        }

        if ($types === []) {
            return true;
        }

        return in_array($article->type->value, array_map('strval', $types), true);
    }

    /**
     * Couverture de presse : assez de jalons datés, sur assez d'années.
     *
     * La garde est éteinte en production (séance 159) : 469 des 479 articles
     * publiés n'ont aucun jalon, l'exiger bloquerait leur republication.
     *
     * @throws WorkflowException
     */
    private function assertPressCoverage(Article $article): void
    {
        $minimum = (int) config('press.minimum.'.$article->type->value, (int) config('press.minimum.TOPIC', 2));
        $years = (int) config('press.years', 2);

        $press = $article->references
            ->filter(fn ($reference): bool => $reference->kind->isPress()
                && $reference->published_on !== null);

        $coveredYears = $press
            ->map(fn ($reference): int => (int) $reference->published_on->year)
            ->unique()
            ->count();

        if ($press->count() < $minimum || $coveredYears < $years) {
            throw new WorkflowException(
                'PRESS_COVERAGE_REQUIRED',
                sprintf(
                    'Un article publié cite au moins %d jalons de presse datés, répartis sur %d années.',
                    $minimum,
                    $years,
                ),
            );
        }
    }

    /**
     * Chaque source renvoie à une page précise, pas à l'accueil d'un site.
     *
     * Le formulaire le refuse déjà à la saisie ; la garde le revérifie à la
     * publication, parce que la restauration d'un article publié repasse par
     * la même porte (séance 158).
     *
     * @throws WorkflowException
     */
    private function assertPrecisePages(Article $article): void
    {
        foreach ($article->references as $reference) {
            foreach ([$reference->url, $reference->archive_url] as $url) {
                if ($url !== null && ReferenceUrl::isHomePage($url)) {
                    throw new WorkflowException(
                        'REFERENCE_HOME_PAGE',
                        "Chaque référence doit pointer vers une page précise, pas vers l'accueil d'un site.",
                    );
                }
            }
        }

        if ($article->cover_image_source_url !== null
            && ReferenceUrl::isHomePage($article->cover_image_source_url)) {
            throw new WorkflowException(
                'IMAGE_SOURCE_HOME_PAGE',
                "L'adresse de l'image doit pointer vers une page précise, pas vers l'accueil d'un site.",
            );
        }
    }

    /** Enregistre une version du jalon et avance le compteur courant. */
    private function snapshot(Article $article, User $actor, string $reason): void
    {
        $content = $article->content;

        $number = (int) $article->current_version + 1;

        ArticleVersion::create([
            'article_id' => $article->getKey(),
            'number' => $number,
            'title' => $article->title,
            'summary' => $article->summary,
            'content' => $content,
            'content_hash' => ArticleVersion::hashContent($content),
            'author_id' => $actor->getKey(),
            'reason' => $reason,
        ]);

        $article->current_version = $number;
        $article->save();
    }
}
