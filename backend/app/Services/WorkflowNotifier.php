<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Mail\ArticlePublished;
use App\Mail\ArticleRevisionRequested;
use App\Mail\ArticleSubmitted;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Courriels du workflow éditorial — trois moments, pas trois de plus.
 *
 * `submit` prévient la rédaction (EDITOR et ADMIN en activité), `request_revision`
 * et `publish` préviennent l'auteur. Personne n'est prévenu de sa propre action :
 * un éditeur qui publie son article n'a pas besoin d'un courriel.
 *
 * L'envoi est **synchrone** : la file d'attente du projet n'a pas de travailleur,
 * un `queue()` resterait dans la table `jobs`. Un SMTP qui ne répond pas ne doit
 * jamais faire échouer une transition déjà enregistrée : l'erreur part au
 * journal, l'action reste faite.
 */
final class WorkflowNotifier
{
    /**
     * @param  string  $action  action du workflow qui vient d'être appliquée
     */
    public function notify(Article $article, string $action, User $actor, ?string $comment = null): void
    {
        try {
            match ($action) {
                'submit' => $this->submitted($article, $actor),
                'request_revision' => $this->revisionRequested($article, $actor, (string) $comment),
                'publish' => $this->published($article, $actor),
                default => null,
            };
        } catch (Throwable $exception) {
            Log::error('Workflow : courriel non envoyé.', [
                'article' => $article->getKey(),
                'action' => $action,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /** La rédaction apprend qu'un brouillon attend une relecture. */
    private function submitted(Article $article, User $actor): void
    {
        $recipients = User::query()
            ->whereIn('role', [UserRole::EDITOR->value, UserRole::ADMIN->value])
            ->whereNull('suspended_at')
            ->whereKeyNot($actor->getKey())
            ->orderBy('name')
            ->get();

        foreach ($recipients as $recipient) {
            Mail::to($recipient->email)->send(new ArticleSubmitted($article, $actor));
        }
    }

    /** L'auteur apprend ce qu'il doit corriger. */
    private function revisionRequested(Article $article, User $actor, string $comment): void
    {
        $author = $this->authorOf($article, $actor);

        if ($author === null) {
            return;
        }

        Mail::to($author->email)->send(new ArticleRevisionRequested($article, $actor, $comment));
    }

    /** L'auteur reçoit l'adresse publique de son article. */
    private function published(Article $article, User $actor): void
    {
        $author = $this->authorOf($article, $actor);

        if ($author === null) {
            return;
        }

        Mail::to($author->email)->send(new ArticlePublished($article, $actor));
    }

    /**
     * Auteur à prévenir, ou null quand il n'y a rien à faire : auteur supprimé,
     * compte suspendu, ou auteur qui est lui-même l'auteur de l'action.
     */
    private function authorOf(Article $article, User $actor): ?User
    {
        // `author()->first()` et non la propriété : un identifiant orphelin
        // donne bien null, là où la propriété est typée non nulle.
        $author = $article->author()->first();

        if ($author === null || $author->isSuspended()) {
            return null;
        }

        return $author->getKey() === $actor->getKey() ? null : $author;
    }
}
