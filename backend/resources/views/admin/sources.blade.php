@extends('admin.layout')

@section('title', 'Contrôle des sources')
@section('eyebrow', 'Qualité')
@section('lead', 'Le dernier passage de la commande `articles:check-sources` : quand il a eu lieu, ce qu’il a trouvé, et les adresses qui ne répondent pas.')

@section('content')
    @if ($refresh)
        <div class="card">
            <p class="meta" style="margin:0">
                Le dernier contrôle a plus de sept jours : un nouveau vient de démarrer.
                Il dure quelques minutes ; le résultat s’affichera au prochain chargement de cette page.
            </p>
        </div>
    @endif

    @if ($attempt !== null)
        <div class="card">
            <h2>Dernière tentative automatique</h2>
            <p class="meta" style="margin:0">
                {{ $attempt->utc()->isoFormat('D MMMM YYYY à HH:mm') }} UTC
                · {{ $attempt->diffForHumans(short: true) }}
                @if ($attemptWithoutReport)
                    · <strong>sans rapport écrit</strong> : le contrôle est en cours, ou le serveur l’a interrompu.
                @else
                    · le contrôle a écrit son rapport.
                @endif
            </p>
        </div>
    @endif

    @if ($report === null)
        <div class="card">
            <div class="empty">
                <strong>Aucun contrôle enregistré</strong>
                @if ($refresh)
                    Le contrôle est en cours : rechargez cette page dans quelques minutes.
                    S’il ne rend rien, lancez <code>php artisan articles:check-sources</code> sur le serveur.
                @else
                    Lancez <code>php artisan articles:check-sources</code> sur le serveur : le résultat s’affichera ici.
                @endif
            </div>
        </div>
    @else
        @php
            $results = $report['results'];
            $labels = [
                'ok' => ['Joignables', 'good'],
                'blocked' => ['Refusées aux robots', ''],
                'unavailable' => ['Indisponibles', 'bad'],
                'unreachable' => ['Sans réponse', 'bad'],
            ];
            $checkedAt = $report['checked_at'] !== null ? Illuminate\Support\Carbon::parse($report['checked_at']) : null;
        @endphp

        <div class="card">
            <h2>Dernier contrôle</h2>
            <p class="meta" style="margin:0 0 14px">
                @if ($checkedAt === null)
                    Date inconnue.
                @else
                    {{ $checkedAt->utc()->isoFormat('D MMMM YYYY à HH:mm') }} UTC
                    · {{ $checkedAt->diffForHumans(short: true) }}
                @endif
                · {{ $report['urls'] }} adresse{{ $report['urls'] > 1 ? 's' : '' }}
                pour {{ $report['references'] }} référence{{ $report['references'] > 1 ? 's' : '' }}
                et {{ $report['articles'] }} article{{ $report['articles'] > 1 ? 's' : '' }} publié{{ $report['articles'] > 1 ? 's' : '' }}.
            </p>

            <ul class="quality">
                @foreach ($labels as $verdict => [$label, $tone])
                    <li class="{{ $tone }}">
                        <span>{{ $label }}</span>
                        <span class="n">{{ $results[$verdict] ?? 0 }}</span>
                    </li>
                @endforeach
            </ul>

            <p class="meta" style="margin:12px 0 0">
                Un refus 403 ou 429 dépend de la machine qui interroge : ces adresses restent à ouvrir à la main.
                Seul « indisponible » dit une adresse morte.
            </p>
        </div>

        <div class="card">
            <h2>Adresses non joignables</h2>
            @if ($report['problems'] === [])
                <div class="empty">
                    <strong>Tout répond</strong>
                    Aucune adresse ne pose problème lors de ce contrôle.
                </div>
            @else
                <table class="table">
                    <thead>
                    <tr>
                        <th>Adresse</th>
                        <th>Verdict</th>
                        <th>Code</th>
                        <th>Articles</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($report['problems'] as $problem)
                        @php
                            $verdict = (string) ($problem['verdict'] ?? '');
                            $tone = match ($verdict) {
                                'unavailable' => 'revision_requested',
                                'unreachable' => 'revision_requested',
                                default => 'submitted',
                            };
                            $name = match ($verdict) {
                                'blocked' => 'Refusée aux robots',
                                'unavailable' => 'Indisponible',
                                'unreachable' => 'Sans réponse',
                                default => $verdict,
                            };
                        @endphp
                        <tr>
                            <td>
                                <a class="t" href="{{ $problem['url'] ?? '#' }}" target="_blank" rel="noopener noreferrer">
                                    {{ $problem['url'] ?? '(adresse absente)' }}
                                </a>
                                @if (! empty($problem['error']))
                                    <div class="meta">{{ $problem['error'] }}</div>
                                @endif
                            </td>
                            <td><span class="pill {{ $tone }}">{{ $name }}</span></td>
                            <td class="meta">{{ $problem['status'] ?? '—' }}</td>
                            <td class="meta">{{ implode(', ', (array) ($problem['articles'] ?? [])) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif
@endsection
