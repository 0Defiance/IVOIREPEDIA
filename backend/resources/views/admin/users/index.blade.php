@extends('admin.layout')

@section('title', 'Comptes')
@section('eyebrow', 'Administration')
@section('lead', 'Les rôles ouvrent des droits : un contributeur écrit et soumet, un éditeur révise et publie, un administrateur gère les comptes et supprime.')

@section('content')
    <div class="toolbar">
        <form method="get" action="{{ route('admin.users.index') }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Nom ou adresse…" aria-label="Rechercher un compte">
            <button class="btn ghost small" type="submit">Rechercher</button>
        </form>
        <span class="meta">{{ $users->total() }} compte{{ $users->total() > 1 ? 's' : '' }}</span>
    </div>

    <div class="card">
        <table class="table">
            <thead>
            <tr>
                <th>Compte</th>
                <th>Articles</th>
                <th>Rôle</th>
                <th>État</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>
                        <span class="t">{{ $user->name }}</span>
                        @if (auth()->id() === $user->id)
                            <span class="meta">(vous)</span>
                        @endif
                        <div class="meta">
                            {{ $user->email }}
                            @if ($user->email_verified_at !== null)
                                <span class="pill published"
                                      title="Confirmée le {{ $user->email_verified_at->translatedFormat('j F Y') }}">Adresse confirmée</span>
                            @else
                                <span class="pill draft">Adresse non confirmée</span>
                            @endif
                        </div>
                        @if ($lastAction = $user->latestAccountAction)
                            <div class="meta" title="{{ $lastAction->comment }}">
                                {{ $lastAction->label() }} par {{ $lastAction->actor?->name ?? 'un compte supprimé' }}
                                le {{ $lastAction->created_at?->translatedFormat('j F Y') }}
                            </div>
                        @endif
                        @if ($user->accountActions->isNotEmpty())
                            <details style="margin-top:4px">
                                <summary class="meta" style="cursor:pointer">
                                    Historique des actions ({{ $user->accountActions->count() }})
                                </summary>
                                <ul style="margin:6px 0 0;padding-left:16px">
                                    @foreach ($user->accountActions as $action)
                                        <li class="meta" style="margin-bottom:4px">
                                            {{ $action->created_at?->translatedFormat('j F Y à H:i') }} —
                                            <strong>{{ $action->label() }}</strong>
                                            par {{ $action->actor?->name ?? 'un compte supprimé' }}
                                            @if ($action->comment): {{ $action->comment }}@endif
                                        </li>
                                    @endforeach
                                </ul>
                            </details>
                        @endif
                    </td>
                    <td class="meta">{{ $user->articles_count }}</td>
                    <td>
                        @can('changeRole', $user)
                            <form method="post" action="{{ route('admin.users.role', $user) }}" style="display:flex;gap:6px">
                                @csrf
                                @method('patch')
                                <select name="role" style="width:auto" aria-label="Rôle de {{ $user->name }}">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->value }}" @selected($user->role === $role)>
                                            {{ $role->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="btn ghost small" type="submit">Changer</button>
                            </form>
                        @else
                            <span class="pill {{ $user->role->value === 'ADMIN' ? 'published' : 'draft' }}">
                                {{ $user->role->label() }}
                            </span>
                        @endcan
                    </td>
                    <td>
                        @if ($user->isSuspended())
                            <span class="pill revision_requested">Suspendu</span>
                        @else
                            <span class="pill published">Actif</span>
                        @endif
                    </td>
                    <td>
                        @if ($user->email_verified_at === null)
                            @can('resendVerification', $user)
                                <form method="post" action="{{ route('admin.users.email-verification', $user) }}"
                                      style="margin-bottom:6px">
                                    @csrf
                                    <button class="btn ghost small" type="submit">Renvoyer le lien</button>
                                </form>
                            @endcan
                        @endif
                        @if ($user->isSuspended())
                            @can('reinstate', $user)
                                <form method="post" action="{{ route('admin.users.reinstate', $user) }}">
                                    @csrf
                                    <button class="btn ghost small" type="submit">Réactiver</button>
                                </form>
                            @endcan
                        @else
                            @can('suspend', $user)
                                <form method="post" action="{{ route('admin.users.suspend', $user) }}">
                                    @csrf
                                    <button class="btn danger small" type="submit">Suspendre</button>
                                </form>
                            @endcan
                        @endif
                        @can('changeEmail', $user)
                            <details style="margin-top:6px">
                                <summary class="meta" style="cursor:pointer">Rétablir l’adresse</summary>
                                <form method="post" action="{{ route('admin.users.email', $user) }}"
                                      style="display:flex;gap:6px;margin-top:6px">
                                    @csrf
                                    <input type="email" name="email" required placeholder="Nouvelle adresse…"
                                           aria-label="Nouvelle adresse de secours pour {{ $user->name }}">
                                    <button class="btn ghost small" type="submit">Envoyer</button>
                                </form>
                            </details>
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <p class="meta" style="margin-top:12px">
        Suspendre un compte coupe aussi ses jetons : l’application de la personne est déconnectée immédiatement.
        Le dernier administrateur ne peut être ni suspendu ni rétrogradé.
        « Rétablir l’adresse » envoie un lien vers une nouvelle adresse : rien ne change avant le clic,
        et le clic confirme l’adresse, ce qui ouvre la réinitialisation du mot de passe et les rôles éditoriaux.
    </p>
@endsection
