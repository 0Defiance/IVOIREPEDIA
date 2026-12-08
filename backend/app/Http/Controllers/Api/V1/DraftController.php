<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Enums\EditorialActionType;
use App\Exceptions\WorkflowException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DraftRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\EditorialAction;
use App\Models\User;
use App\Services\ArticleService;
use App\Support\ArticleSlugs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Écriture d'un brouillon depuis l'application (Sprint 2, EF-ART-01).
 *
 * Le panneau garde son formulaire ; l'application dispose du même droit
 * d'écriture, avec la même policy (`ArticlePolicy`) et le même format de
 * contenu. `lock_version` porte le conflit optimiste : deux onglets qui
 * enregistrent la même version, et le second reçoit 409 au lieu d'écraser.
 */
class DraftController extends Controller
{
    public function store(DraftRequest $request): JsonResponse
    {
        Gate::authorize('create', Article::class);

        /** @var User $user */
        $user = $request->user();

        $article = new Article([
            'title' => (string) $request->input('title'),
            'summary' => (string) $request->input('summary'),
            'content' => $request->content(),
            'type' => ArticleType::TOPIC,
            'status' => ArticleStatus::DRAFT,
            'category_id' => $this->categoryId($request),
            'author_id' => $user->getKey(),
            'lock_version' => 0,
            'current_version' => 0,
        ]);

        $article->slug = ArticleSlugs::unique((string) $request->input('title'));
        $article->save();

        $this->journal($article, $user->getKey(), 'Création du brouillon depuis l’application');

        return response()->json(['data' => $this->payload($article)], 201);
    }

    public function update(DraftRequest $request, Article $article): JsonResponse
    {
        Gate::authorize('update', $article);

        $current = (int) $article->lock_version;
        $given = $request->input('lock_version');

        // Le formulaire dit sur quelle version il a travaillé : une autre
        // valeur signifie qu'un tiers a enregistré entre-temps.
        if ($given !== null && (int) $given !== $current) {
            return response()->json([
                'error' => [
                    'code' => 'VERSION_CONFLICT',
                    'message' => 'Cet article a été modifié ailleurs. Rechargez-le avant d’enregistrer.',
                    'lock_version' => $current,
                ],
            ], 409);
        }

        $title = (string) $request->input('title');
        $titleChanged = $article->title !== $title;

        $article->fill([
            'title' => $title,
            'summary' => (string) $request->input('summary'),
            'content' => $request->content(),
            'category_id' => $this->categoryId($request),
        ]);

        // Comme au panneau : l'adresse d'un article sorti du brouillon ne bouge
        // plus, les liens publiés restent valides.
        if ($titleChanged && $article->status === ArticleStatus::DRAFT) {
            $article->slug = ArticleSlugs::unique($title, $article->getKey());
        }

        $article->lock_version = $current + 1;
        $article->save();

        /** @var User $user */
        $user = $request->user();

        $this->journal($article, $user->getKey(), 'Enregistrement depuis l’application');

        return response()->json(['data' => $this->payload($article)]);
    }

    /**
     * Dépose le brouillon pour relecture : même transition que le panneau
     * (`ArticleService::transition`), donc mêmes règles d'auteur, même jalon
     * de version et mêmes courriels aux éditeurs.
     */
    public function submit(Request $request, Article $article, ArticleService $service): JsonResponse
    {
        Gate::authorize('transition', [$article, 'submit']);

        $request->validate([
            'lock_version' => ['nullable', 'integer', 'min:0'],
        ], [
            'lock_version.integer' => 'La version de l’article est invalide.',
            'lock_version.min' => 'La version de l’article est invalide.',
        ]);

        // Même verrou que l'enregistrement : le dépôt porte sur la version que
        // l'écran a affichée. Une autre valeur signifie qu'un tiers a
        // enregistré entre-temps, et les éditeurs reliraient alors un texte
        // que l'auteur n'a pas vu (séance 183).
        $expected = $request->input('lock_version');
        $current = (int) $article->lock_version;

        if ($expected !== null && (int) $expected !== $current) {
            return response()->json([
                'error' => [
                    'code' => 'VERSION_CONFLICT',
                    'message' => 'Cet article a été modifié ailleurs. Rechargez-le avant de le déposer en relecture.',
                    'lock_version' => $current,
                ],
            ], 409);
        }

        /** @var User $user */
        $user = $request->user();

        try {
            $service->transition($article, 'submit', $user);
        } catch (WorkflowException $exception) {
            return response()->json([
                'error' => [
                    'code' => 'WORKFLOW_REFUSED',
                    'message' => $exception->getMessage(),
                ],
            ], 422);
        }

        return response()->json(['data' => $this->payload($article->refresh())]);
    }

    private function categoryId(DraftRequest $request): string
    {
        return (string) Category::query()
            ->where('slug', (string) $request->input('category'))
            ->value('id');
    }

    private function journal(Article $article, string $actorId, string $comment): void
    {
        EditorialAction::create([
            'article_id' => $article->getKey(),
            'actor_id' => $actorId,
            'type' => EditorialActionType::EDIT,
            'from_status' => $article->status,
            'to_status' => $article->status,
            'comment' => $comment,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Article $article): array
    {
        return [
            'id' => $article->getKey(),
            'title' => $article->title,
            'slug' => $article->slug,
            'status' => $article->status->value,
            'lock_version' => (int) $article->lock_version,
            'updated_at' => $article->updated_at?->toIso8601String(),
        ];
    }
}
