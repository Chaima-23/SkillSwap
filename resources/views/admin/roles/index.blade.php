
@extends('layouts.admin')

@section('page', 'Gestion des rôles')

@section('content')

<div class="card-x">

    <h5 class="mb-3">Gestion des rôles</h5>

    <table class="tbl">
        <thead>
            <tr>
                <th>Rôle</th>
                <th>Permissions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($roles as $role)
                <tr>
                    <td>{{ ucfirst($role->name) }}</td>

                    <td>
                        @forelse($role->permissions as $permission)
                            <span class="badge bg-primary">
                                {{ $permission->name }}
                            </span>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Aucun rôle trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
