@extends('admin.layout')

@use('App\Enums\ArticleStatus')

@section('title', 'Tableau de bord')
@section('eyebrow', 'Rédaction')
@section('lead', 'Ce qui demande une décision aujourd’hui : la file de relecture, vos brouillons, et les articles publiés qui manquent encore de quelque chose.')

@section('actions')
    <a class="btn primary" href="{{ route('admin.articles.create') }}">Écrire un article</a>
@endsection

@section('content')
    <div class="stats">
        <div class="stat">
            <div class="n">{{ $counts[ArticleStatus::DRAFT->value] }}</div>
            <div class="k">Brouillons</div>
        </div>
        <div class="stat hl">
            <div class="n">{{ $counts[ArticleStatus::SUBMITTED->value] + $counts[ArticleStatus::IN_REVIEW->value] }}</div>
            <div class="k">En relecture</div>
        </div>
        <div class="stat">
            <div class="n">{{ $counts[ArticleStatus::REVISION_REQUESTED->value] }}</div>
            <div class="k">Révisions demandées</div>
        </div>
        <div class="stat">
            <div class="n">{{ $counts[ArticleStatus::APPROVED->value] }}</div>
            <div class="k">Approuvés</div>
        </div>
        <div class="stat">
            <div class="n">{{ $totalPublished }}</div>
            <div class="k">Publiés</div>
        </div>
    </div>

    @if ($problems !== [])
        <div class="card" style="margin-bottom:18px">
            <h2>À traiter</h2>
            <ul class="problems">
                @foreach ($problems as $problem)
                    <li>
                        <span>{{ $problem['text'] }}</span>
                        @if ($problem['href'] !== null)
                            <a href="{{ $problem['href'] }}">{{ $problem['label'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cols">
        <div>
            @if (auth()->user()->role->canReview())
            <div class="card">
                <h2>File de relecture</h2>
                @if ($queue->isEmpty())
                    <div class="empty">
                        <strong>Rien à relire</strong>
                        Aucun article n’attend de décision.
                    </div>
                @else
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Article</th>
                            <th>Statut</th>
                            <th>Auteur</th>
                            <th>Attente</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($queue as $article)
                            <tr>
                                <td>
                                    <a class="t" href="{{ route('admin.articles.show', $article) }}">{{ $article->title }}</a>
                                    <div class="meta">{{ $article->category?->name }}</div>
                                </td>
                                <td>
                                    <span class="pill {{ $article->status->tone() }}">{{ $article->status->label() }}</span>
                                </td>
                                <td class="meta">{{ $article->author?->name }}</td>
                                <td class="meta">
                                    {{ $article->updated_at?->diffForHumans(short: true) }}
                                    @if ($article->updated_at !== null && $article->updated_at->lt(now()->subDays(7)))
                                        <div class="error">plus de 7 jours</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            @endif

            <div class="card">
                <h2>Mes brouillons</h2>
                @if ($drafts->isEmpty())
                    <div class="empty">
                        <strong>Aucun brouillon</strong>
                        Commencez un article quand vous voulez.
                    </div>
                @else
                    <table class="table">
                        <tbody>
                        @foreach ($drafts as $article)
                            <tr>
                                <td>
                                    <a class="t" href="{{ route('admin.articles.show', $article) }}">{{ $article->title }}</a>
                                    <div class="meta">{{ $article->category?->name }}</div>
                                </td>
                                <td><span class="pill {{ $article->status->tone() }}">{{ $article->status->label() }}</span></td>
                                <td class="meta">{{ $article->updated_at?->diffForHumans(short: true) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div>
            <div class="card">
                <h2>Qualité des articles publiés</h2>
                <ul class="quality">
                    @foreach ($quality as $label => $total)
                        <li class="{{ $total === 0 ? 'good' : 'bad' }}">
                            <span>{{ $label }}</span>
                            <span class="n">{{ $total }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="meta" style="margin:10px 0 0">
                    Un article sans source ne devrait pas rester publié : chaque fait doit pouvoir être vérifié.
                </p>
            </div>

            <div class="card" id="couverture">
                <h2>Couverture du référentiel</h2>
                <p class="meta" style="margin:0 0 12px">
                    @if ($coverage['calculated_at'] !== null)
                        Calcul du {{ \Illuminate\Support\Carbon::parse($coverage['calculated_at'])->utc()->isoFormat('D MMMM YYYY à HH:mm') }} UTC
                    @else
                        Calcul du {{ $coverage['calculated_on'] }}
                    @endif
                    · {{ $coverage['published'] }} cible{{ $coverage['published'] > 1 ? 's' : '' }} couverte{{ $coverage['published'] > 1 ? 's' : '' }}
                    sur {{ $coverage['targets'] }}
                    ({{ number_format($coverage['percent'], 1, ',', ' ') }} %).
                </p>

                @if ($coverageDistricts === [])
                    <div class="empty">
                        <strong>Rien ne manque</strong>
                        Tous les districts du référentiel ont leurs articles.
                    </div>
                @else
                    <ul class="quality">
                        @foreach ($coverageDistricts as $district)
                            <li class="{{ $district['missing'] === $district['targets'] ? 'bad' : '' }}">
                                <span>{{ $district['name'] }}</span>
                                <span class="n">{{ $district['published'] }}/{{ $district['targets'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <p class="meta" style="margin:10px 0 0">
                    Les cinq districts les plus incomplets.
                    <a href="{{ route('admin.coverage') }}">Ouvrir la couverture</a>
                </p>
            </div>

            <div class="card" id="tache-planifiee">
                <h2>Tâche planifiée</h2>

                @if ($schedulerLastRun === null)
                    <p class="backup-stale">
                        Aucun passage : la tâche planifiée du panneau n’a jamais lancé
                        <code>php artisan schedule:run</code>.
                    </p>
                @elseif ($schedulerStale)
                    <p class="backup-stale">
                        {{-- Une seule ligne : le texte reste lisible tel quel dans le HTML. --}}
                        Tâche arrêtée : aucun passage depuis {{ max(1, (int) abs($schedulerLastRun->diffInMinutes(now()))) }} minutes (seuil {{ \App\Support\SchedulerHeartbeat::STALE_MINUTES }} minutes).
                        La tâche planifiée du panneau ne lance plus
                        <code>php artisan schedule:run</code>.
                    </p>
                @endif

                <ul class="quality">
                    <li class="{{ $schedulerStale ? 'bad' : 'good' }}">
                        <span>Dernier passage</span>
                        <span class="meta">
                            @if ($schedulerLastRun === null)
                                jamais
                            @else
                                {{ $schedulerLastRun->utc()->isoFormat('D MMMM YYYY à HH:mm') }} UTC
                                · {{ $schedulerLastRun->diffForHumans(short: true) }}
                            @endif
                        </span>
                    </li>
                </ul>

                <p class="meta" style="margin:10px 0 0">
                    @if ($schedulerStale)
                        La sauvegarde de nuit et le contrôle hebdomadaire des sources reposent
                        sur leurs déclencheurs de secours. Les étapes pour créer ou rétablir la
                        tâche sont dans <code>docs/DEPLOIEMENT.md</code>, §3.
                    @else
                        C’est elle qui lance la sauvegarde de 3 h 30, la purge de 4 h 10 et le
                        contrôle des sources du lundi 5 h.
                    @endif
                </p>
            </div>

            <div class="card" id="sauvegardes">
                <h2>Sauvegardes</h2>

                @if ($backup['stale'])
                    <p class="backup-stale">
                        @if ($backup['last'] === null)
                            Aucun dump de la base : la sauvegarde n’a jamais abouti.
                        @else
                            Aucune sauvegarde depuis {{ intdiv((int) $backup['age'], 3600) }} h (seuil {{ intdiv($backup['after'], 3600) }} h).
                        @endif
                    </p>
                @endif

                <ul class="quality">
                    <li class="{{ $backup['stale'] ? 'bad' : 'good' }}">
                        <span>Dernier dump</span>
                        <span class="meta">
                            @if ($backup['last'] === null)
                                aucun
                            @else
                                {{ gmdate('d/m/Y H:i', $backup['last']) }} UTC
                                · {{ intdiv((int) $backup['age'], 3600) }} h
                            @endif
                        </span>
                    </li>
                    <li class="{{ $backup['offsite'] && $backup['copiedAt'] !== null ? 'good' : 'bad' }}">
                        <span>Copie hors-site</span>
                        <span class="meta">
                            @if (! $backup['offsite'])
                                désactivée
                            @elseif ($backup['copiedAt'] === null)
                                jamais
                            @else
                                {{ gmdate('d/m/Y H:i', $backup['copiedAt']) }} UTC
                                · {{ intdiv(max(0, time() - $backup['copiedAt']), 3600) }} h
                            @endif
                        </span>
                    </li>
                </ul>

                <p class="meta" style="margin:10px 0 0">
                    Une copie qui ne quitte pas l’hébergeur ne protège pas de la perte du compte.
                </p>
            </div>

            <div class="card" id="espace">
                <h2>Espace disque et base</h2>

                @if ($storage['diskLow'])
                    <p class="backup-stale">
                        Le disque est presque plein : {{ \App\Support\StorageWatch::human($storage['free']) }} libres (seuil {{ \App\Support\StorageWatch::human($storage['diskFloor']) }}).
                    </p>
                @endif

                @if ($storage['databaseLarge'])
                    <p class="backup-stale">
                        La base dépasse le seuil : {{ \App\Support\StorageWatch::human($storage['database']) }} (seuil {{ \App\Support\StorageWatch::human($storage['databaseMax']) }}).
                    </p>
                @endif

                <ul class="quality">
                    <li class="{{ $storage['diskLow'] ? 'bad' : 'good' }}">
                        <span>Disque libre</span>
                        <span class="meta">
                            {{ \App\Support\StorageWatch::human($storage['free']) }}
                            @if ($storage['total'] !== null)
                                sur {{ \App\Support\StorageWatch::human($storage['total']) }}
                            @endif
                        </span>
                    </li>
                    <li class="{{ $storage['databaseLarge'] ? 'bad' : 'good' }}">
                        <span>Base de données</span>
                        <span class="meta">{{ \App\Support\StorageWatch::human($storage['database']) }}</span>
                    </li>
                </ul>

                <p class="meta" style="margin:10px 0 0">
                    Un disque plein arrête d’abord les dumps, puis les sessions.
                </p>
            </div>

            <div class="card">
                <h2>Dernières actions</h2>
                @if ($activity->isEmpty())
                    <div class="empty">
                        <strong>Journal vide</strong>
                        Les transitions apparaîtront ici.
                    </div>
                @else
                    <ul class="activity">
                        @foreach ($activity as $action)
                            <li>
                                <div class="what">
                                    {{ $action->type->label() }}
                                    — {{ $action->article?->title ?? 'article supprimé' }}
                                </div>
                                <div class="when">
                                    {{ $action->actor?->name }} · {{ $action->created_at?->diffForHumans(short: true) }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection
