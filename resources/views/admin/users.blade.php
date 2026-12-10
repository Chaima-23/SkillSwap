
@extends('layouts.admin')

@section('page', 'Utilisateurs')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="card-x">

    <form class="row g-2 mb-3" method="GET" action="{{ route('admin.users') }}">

        <div class="col-md-6">
            <div class="position-relative">
                <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-secondary"></i>
                <input
                    name="q"
                    value="{{ request('q') }}"
                    class="form-control ps-5"
                    placeholder="Rechercher un nom ou un email"
                    aria-label="Recherche">
            </div>
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select" aria-label="Statut">
                <option value="">Tous les statuts</option>
                <option value="active" @selected(request('status') === 'active')>Actifs</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspendus</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-center gap-2">
            <button class="btn-p">Filtrer</button>
            <span class="text-secondary">
                {{ $users->total() }} utilisateur{{ $users->total() > 1 ? 's' : '' }}
            </span>
        </div>

    </form>

    <div class="tbl-wrap">

        <table class="tbl">

            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Rôle</th>
                    <th>Filière</th>
                    <th>Solde</th>
                    <th>Offres</th>
                    <th>Inscrit le</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $u)

                    <tr>

                        <td>
                            <div class="who">
                                <span class="av" style="--c:{{ $u->color }}">
                                    {{ $u->initials }}
                                </span>

                                <div>
                                    <strong>{{ $u->name }}</strong>
                                    <small>{{ $u->email }}</small>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($u->hasRole('moderator'))
                                <span class="badge bg-success">Modérateur</span>
                            @else
                                <span class="badge bg-primary">Étudiant</span>
                            @endif
                        </td>

                        <td>{{ $u->field_of_study ?? '-' }}</td>

                        <td>
                            <strong>{{ $u->credits }} h</strong>
                        </td>

                        <td>{{ $u->offers_count }}</td>

                        <td>{{ $u->created_at->format('d/m/Y') }}</td>

                        <td>
                            <x-status-badge :status="$u->status"/>
                        </td>

                        <td class="text-nowrap">

                            <button
                                type="button"
                                class="btn-s"
                                data-user="{{ json_encode([
                                    'name' => $u->name,
                                    'email' => $u->email,
                                    'field' => $u->field_of_study ?? '-',
                                    'credits' => $u->credits,
                                    'offers' => $u->offers_count,
                                    'since' => $u->created_at->format('d/m/Y'),
                                    'status' => $u->isActive() ? 'Actif' : 'Suspendu',
                                    'bio' => $u->bio ?? '-'
                                ]) }}">
                                Voir
                            </button>

                            @can('role.manage')

                                @if(!$u->hasRole('admin') && !$u->is(auth()->user()))

                                    <form
                                        method="POST"
                                        action="{{ route('admin.users.role', $u) }}"
                                        class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="role"
                                            class="form-select form-select-sm mb-1">

                                            <option
                                                value="student"
                                                @selected(!$u->hasRole('moderator'))>
                                                Étudiant
                                            </option>

                                            <option
                                                value="moderator"
                                                @selected($u->hasRole('moderator'))>
                                                Modérateur
                                            </option>

                                        </select>

                                        <button type="submit" class="btn-s">
                                            Enregistrer le rôle
                                        </button>

                                    </form>

                                @endif

                            @endcan

                            <form
                                method="POST"
                                action="{{ route('admin.users.status', $u) }}"
                                class="d-inline"
                                data-confirm-title="{{ $u->isActive() ? 'Suspendre '.$u->name.' ?' : 'Réactiver '.$u->name.' ?' }}"
                                data-confirm-text="{{ $u->isActive() ? 'Il ne pourra plus se connecter ni agir sur la plateforme.' : 'Il retrouvera l\'accès à son compte.' }}"
                                data-confirm-ok="{{ $u->isActive() ? 'Suspendre' : 'Réactiver' }}"
                                @if($u->isActive()) data-confirm-danger="1" @endif>

                                @csrf
                                @method('PATCH')

                                <button class="btn-s {{ $u->isActive() ? 'no' : 'ok' }}">
                                    {{ $u->isActive() ? 'Suspendre' : 'Réactiver' }}
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            <div class="empty">
                                <i class="bi bi-person-x"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Aucun utilisateur trouvé.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $users->links() }}

</div>

@endsection
