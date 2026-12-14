<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\EditorialAction;
use App\Models\User;
use App\Support\BackupWatch;
use App\Support\CoverageReport;
use App\Support\ErrorWatch;
use App\Support\OffsiteBackups;
use App\Support\SchedulerHeartbeat;
use App\Support\SourceCheckReport;
use App\Support\StorageWatch;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Accueil du panneau : ce sur quoi l'équipe doit agir aujourd'hui.
 *
 * Quatre blocs seulement — la file de relecture, les brouillons de la
 * personne connectée, les défauts de qualité des articles publiés et les
 * dernières actions. Un tableau de bord qui liste tout ne sert à rien.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $counts = [];

        foreach (ArticleStatus::cases() as $status) {
            $counts[$status->value] = Article::query()->where('status', $status)->count();
        }

        // La file de relecture ne concerne que les rôles qui peuvent trancher :
        // un contributeur n'a pas à voir les articles des autres.
        $queue = $user->role->canReview()
            ? Article::query()
                ->with(['author', 'category'])
                ->whereIn('status', [ArticleStatus::SUBMITTED, ArticleStatus::IN_REVIEW])
                ->oldest('updated_at')
                ->limit(10)
                ->get()
            : collect();

        $drafts = Article::query()
            ->with('category')
            ->where('author_id', $user->getKey())
            ->whereIn('status', [ArticleStatus::DRAFT, ArticleStatus::REVISION_REQUESTED])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $published = Article::query()->where('status', ArticleStatus::PUBLISHED);

        // SQLite compte les caractères avec LENGTH, MySQL avec CHAR_LENGTH :
        // la même métrique doit fonctionner en test et en production.
        $length = DB::connection()->getDriverName() === 'sqlite' ? 'LENGTH' : 'CHAR_LENGTH';

        $quality = [
            'sans source' => (clone $published)->whereDoesntHave('references')->count(),
            'sans image' => (clone $published)->whereNull('cover_image_url')->count(),
            'sans texte alternatif' => (clone $published)
                ->whereNotNull('cover_image_url')
                ->where(fn ($query) => $query->whereNull('cover_image_alt')->orWhere('cover_image_alt', ''))
                ->count(),
            'résumé trop court' => (clone $published)->whereRaw($length.'(summary) < 80')->count(),
        ];

        $activity = EditorialAction::query()
            ->with(['actor', 'article'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        // État des sauvegardes : deux `stat` sur le dossier des dumps, jamais un
        // accès au disque distant. La question « la sauvegarde tourne-t-elle ? »
        // doit se lire ici, pas dans un SSH.
        $watch = BackupWatch::fromConfig();
        $directory = (string) config('backup.directory');
        $backup = [
            'last' => $watch->lastAt(),
            'age' => $watch->age(),
            'stale' => $watch->stale(),
            'after' => $watch->after(),
            'directory' => $directory,
            'offsite' => OffsiteBackups::enabled(),
            'copiedAt' => OffsiteBackups::copiedAt($directory),
        ];

        // Un repère absent dit que la tâche planifiée du panneau n'a jamais
        // appelé `schedule:run` ; un repère trop vieux dit qu'elle s'est arrêtée.
        // Dans les deux cas, les trois entrées ne partent plus.
        $schedulerLastRun = SchedulerHeartbeat::lastRun();
        $schedulerStale = SchedulerHeartbeat::isStale($schedulerLastRun);

        // Espace disque et taille de la base : deux chiffres qui annoncent une
        // panne avant qu'elle n'arrive. Rien n'est écrit, tout est lu.
        $storageWatch = StorageWatch::fromConfig();
        $storage = [
            'free' => $storageWatch->free(),
            'total' => $storageWatch->total(),
            'database' => $storageWatch->databaseSize(),
            'diskLow' => $storageWatch->diskLow(),
            'databaseLarge' => $storageWatch->databaseLarge(),
            'diskFloor' => $storageWatch->diskFloor(),
            'databaseMax' => $storageWatch->databaseMax(),
        ];

        // Date seule : le rapport complet n'est décodé que sur `/admin/sources`.
        $sourcesCheckedAt = SourceCheckReport::checkedAt();

        // Couverture : le rapport enregistré s'il existe, sinon un calcul
        // direct. La carte ne montre que les cinq districts les plus
        // incomplets ; la liste complète est sur `/admin/couverture`.
        $coverage = CoverageReport::fromFile()->current();
        $coverageDistricts = collect($coverage['districts'])
            ->filter(fn (array $district): bool => (int) $district['missing'] > 0)
            ->sortBy([['percent', 'asc'], ['missing', 'desc'], ['name', 'asc']])
            ->take(5)
            ->values()
            ->all();

        return view('admin.dashboard', [
            'counts' => $counts,
            'backup' => $backup,
            'schedulerLastRun' => $schedulerLastRun,
            'schedulerStale' => $schedulerStale,
            'storage' => $storage,
            'coverage' => $coverage,
            'coverageDistricts' => $coverageDistricts,
            'problems' => $this->problems($schedulerLastRun, $schedulerStale, $backup, $storage, $sourcesCheckedAt),
            'queue' => $queue,
            'drafts' => $drafts,
            'quality' => $quality,
            'activity' => $activity,
            'totalPublished' => (clone $published)->count(),
        ]);
    }

    /**
     * Une seule liste, en haut du tableau de bord : ce qui demande un geste.
     *
     * Les cartes détaillées restent en dessous ; celle-ci évite qu'un bandeau
     * rouge passe inaperçu au milieu de cinq blocs.
     *
     * @param  array{last: ?int, age: ?int, stale: bool, after: int}  $backup
     * @param  array<string, mixed>  $storage
     * @return array<int, array{text: string, href: string|null, label: string|null}>
     */
    private function problems(
        ?Carbon $schedulerLastRun,
        bool $schedulerStale,
        array $backup,
        array $storage,
        ?string $sourcesCheckedAt,
    ): array {
        $problems = [];

        if ($schedulerStale) {
            $problems[] = [
                'text' => $schedulerLastRun === null
                    ? 'La tâche planifiée n’a jamais tourné : aucune entrée ne part d’elle-même.'
                    : 'La tâche planifiée ne passe plus depuis plus de dix minutes.',
                'href' => '#tache-planifiee',
                'label' => 'Voir la carte',
            ];
        }

        if ($backup['stale']) {
            $problems[] = [
                'text' => $backup['last'] === null
                    ? 'Aucun dump de la base : la sauvegarde n’a jamais abouti.'
                    : 'Aucune sauvegarde depuis '.intdiv((int) $backup['age'], 3600).' h (seuil '.intdiv((int) $backup['after'], 3600).' h).',
                'href' => '#sauvegardes',
                'label' => 'Voir la carte',
            ];
        }

        // Un rapport absent n'est pas une panne : c'est un contrôle qui n'a
        // jamais tourné, déjà expliqué sur l'écran des sources.
        if ($sourcesCheckedAt !== null && SourceCheckReport::staleSince() !== null) {
            $problems[] = [
                'text' => 'Le contrôle des sources date de plus de sept jours.',
                'href' => route('admin.sources'),
                'label' => 'Ouvrir les sources',
            ];
        }

        if ($storage['diskLow']) {
            $problems[] = [
                'text' => 'Le disque est presque plein : '.StorageWatch::human($storage['free'])
                    .' libres, seuil '.StorageWatch::human($storage['diskFloor']).'.',
                'href' => '#espace',
                'label' => 'Voir la carte',
            ];
        }

        if ($storage['databaseLarge']) {
            $problems[] = [
                'text' => 'La base dépasse le seuil : '.StorageWatch::human($storage['database'])
                    .' (seuil '.StorageWatch::human($storage['databaseMax']).').',
                'href' => '#espace',
                'label' => 'Voir la carte',
            ];
        }

        $threshold = max(0, (int) config('monitoring.errors.threshold', 5));
        $errors = ErrorWatch::countThisHour();

        if ($threshold > 0 && $errors >= $threshold) {
            $problems[] = [
                'text' => $errors.' erreurs 500 depuis le début de l’heure.',
                'href' => null,
                'label' => null,
            ];
        }

        return $problems;
    }
}
