@extends('admin.layout')

@section('title', 'Couverture')
@section('eyebrow', 'Qualité')
@section('lead', 'Ce que le référentiel attend et ce qui manque encore : par domaine, par district, et cible par cible.')

@section('content')
    @php
        $calculatedAt = $report['calculated_at'] !== null
            ? \Illuminate\Support\Carbon::parse($report['calculated_at'])
            : null;
        $levels = ['DISTRICT' => 'District', 'REGION' => 'Région', 'CITY' => 'Ville'];
        $kinds = [
            'territory' => 'Territoire',
            'person' => 'Personnalité',
            'institution' => 'Institution',
            'topic' => 'Sujet',
        ];
    @endphp

    <div class="stats">
        <div class="stat hl">
            <div class="n">{{ $report['published'] }}</div>
            <div class="k">Cibles couvertes</div>
        </div>
        <div class="stat">
            <div class="n">{{ $report['targets'] }}</div>
            <div class="k">Cibles attendues</div>
        </div>
        <div class="stat">
            <div class="n">{{ $report['missing'] }}</div>
            <div class="k">Manquantes</div>
        </div>
        <div class="stat">
            <div class="n">{{ number_format($report['percent'], 1, ',', ' ') }} %</div>
            <div class="k">Couverture</div>
        </div>
    </div>

    <div class="card">
        <h2>Dernier calcul</h2>
        <p class="meta" style="margin:0">
            @if ($calculatedAt !== null)
                {{ $calculatedAt->utc()->isoFormat('D MMMM YYYY à HH:mm') }} UTC
                · {{ $calculatedAt->diffForHumans(short: true) }}
            @else
                {{ $report['calculated_on'] }}
            @endif
            — <code>php artisan coverage:report</code> enregistre un rapport daté.
        </p>
    </div>

    @if ($report['targets'] === 0)
        <div class="card">
            <div class="empty">
                <strong>Référentiel vide</strong>
                Aucune cible n’est déclarée dans <code>database/data/coverage-targets.php</code>.
            </div>
        </div>
    @else
        <div class="card">
            <h2>Par domaine</h2>
            <ul class="quality">
                @foreach ($report['domains'] as $domain)
                    <li class="{{ $domain['missing'] === 0 ? 'good' : '' }}">
                        <span>{{ $domain['label'] }}</span>
                        <span class="n">{{ $domain['published'] }}/{{ $domain['targets'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="card">
            <h2>Par district</h2>
            <table class="table">
                <thead>
                <tr>
                    <th>District</th>
                    <th>Cibles</th>
                    <th>Couvertes</th>
                    <th>Couverture</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($report['districts'] as $district)
                    <tr>
                        <td class="t">{{ $district['name'] }}</td>
                        <td class="meta">{{ $district['targets'] }}</td>
                        <td class="meta">{{ $district['published'] }}</td>
                        <td class="{{ $district['published'] === $district['targets'] ? 'meta' : 'error' }}">
                            {{ number_format($district['percent'], 1, ',', ' ') }} %
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Cibles manquantes</h2>
            @if ($report['gaps'] === [])
                <div class="empty">
                    <strong>Tout est couvert</strong>
                    Chaque cible du référentiel a son article publié.
                </div>
            @else
                <table class="table">
                    <thead>
                    <tr>
                        <th>Cible</th>
                        <th>Domaine</th>
                        <th>Niveau</th>
                        <th>District</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($report['gaps'] as $gap)
                        <tr>
                            <td>
                                <a class="t" href="{{ route('admin.articles.create') }}">{{ $gap['label'] }}</a>
                                <div class="meta">{{ $gap['key'] }}</div>
                            </td>
                            <td class="meta">{{ $kinds[$gap['kind']] ?? $gap['kind'] }}</td>
                            <td class="meta">{{ $gap['level'] === null ? '—' : ($levels[$gap['level']] ?? $gap['level']) }}</td>
                            <td class="meta">{{ $gap['district_name'] ?? '—' }}</td>
                            <td><a class="btn ghost small" href="{{ route('admin.articles.create') }}">Écrire</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    @endif
@endsection
