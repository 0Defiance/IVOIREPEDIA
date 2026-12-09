@extends('admin.layout')

@section('title', 'Journal des comptes')
@section('eyebrow', 'Traçabilité')
@section('lead', 'Toutes les actions d’administration sur les comptes, du plus récent au plus ancien : rôle, suspension, réactivation et lien de secours, avec leur auteur et leur raison.')

@section('content')
    <div class="toolbar">
        <form method="get" action="{{ route('admin.account-journal') }}" style="flex-wrap:wrap">
            <select name="type" aria-label="Filtrer par type d’action">
                <option value="">Tous les types</option>
                @foreach ($types as $case)
                    <option value="{{ $case }}" @selected($type === $case)>{{ \App\Models\AccountAction::labelOf($case) }}</option>
                @endforeach
            </select>

            <select name="auteur" aria-label="Filtrer par auteur">
                <option value="">Tous les administrateurs</option>
                @foreach ($actors as $actor)
                    <option value="{{ $actor->id }}" @selected($actorId === $actor->id)>{{ $actor->name }}</option>
                @endforeach
            </select>

            <input type="text" name="compte" value="{{ $account }}" placeholder="Compte (nom ou adresse)…"
                   aria-label="Filtrer par compte" style="width:200px">

            <label class="meta" for="du">Du</label>
            <input type="date" id="du" name="du" value="{{ $from ?? '' }}" aria-label="Actions depuis le" style="width:auto">

            <label class="meta" for="au">au</label>
            <input type="date" id="au" name="au" value="{{ $to ?? '' }}" aria-label="Actions jusqu’au" style="width:auto">

            <button class="btn ghost small" type="submit">Filtrer</button>
            @if ($type !== '' || $actorId !== '' || $account !== '' || $from !== null || $to !== null)
                <a class="btn ghost small" href="{{ route('admin.account-journal') }}">Réinitialiser</a>
            @endif
        </form>
        <span class="meta">{{ $actions->total() }} action{{ $actions->total() > 1 ? 's' : '' }}</span>
    </div>

    <div class="card">
        @if ($actions->isEmpty())
            <div class="empty">
                <strong>Aucune action sur un compte</strong>
                Les changements de rôle, suspensions, réactivations et liens de secours apparaissent ici.
            </div>
        @else
            <table class="table">
                <thead>
                <tr>
                    <th>Quand</th>
                    <th>Action</th>
                    <th>Compte</th>
                    <th>Auteur</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($actions as $action)
                    <tr>
                        <td class="meta" title="{{ $action->created_at?->toDateTimeString() }}">
                            {{ $action->created_at?->translatedFormat('j M Y · H:i') }}
                        </td>
                        <td>
                            <span class="t">{{ $action->label() }}</span>
                            @if ($action->comment)
                                <div class="meta">{{ $action->comment }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($action->target !== null)
                                <a class="t"
                                   href="{{ route('admin.users.index', ['q' => $action->target->email]) }}">
                                    {{ $action->target->name }}
                                </a>
                                <div class="meta">{{ $action->target->email }}</div>
                            @else
                                <span class="meta">compte supprimé</span>
                            @endif
                        </td>
                        <td class="meta">{{ $action->actor?->name ?? 'compte supprimé' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($actions->hasPages())
        <div class="pager">
            <nav>
                @if ($actions->onFirstPage())
                    <span>Précédent</span>
                @else
                    <a href="{{ $actions->previousPageUrl() }}">Précédent</a>
                @endif
                <span class="current">{{ $actions->currentPage() }} / {{ $actions->lastPage() }}</span>
                @if ($actions->hasMorePages())
                    <a href="{{ $actions->nextPageUrl() }}">Suivant</a>
                @else
                    <span>Suivant</span>
                @endif
            </nav>
        </div>
    @endif
@endsection
