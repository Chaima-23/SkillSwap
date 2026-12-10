@extends('layouts.admin')
@section('page', 'Signalements')
@section('content')
<div class="card-x">
  <div class="filters d-flex gap-2 flex-wrap mb-3">
    @foreach(['' => 'Tous', 'pending' => 'En attente', 'handled' => 'Traités', 'ignored' => 'Ignorés'] as $value => $label)
    <a class="chipbtn text-decoration-none {{ (string) request('status') === (string) $value ? 'on' : '' }}" href="{{ route('admin.reports', $value ? ['status' => $value] : []) }}">{{ $label }}</a>
    @endforeach
  </div>
  <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Cible</th><th>Motif</th><th>Émis par</th><th>Date</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
    @forelse($reports as $r)
    <tr><td><strong>{{ $r->target_label }}</strong></td><td>{{ $r->reason }}<small class="d-block text-secondary">{{ $r->description }}</small></td><td>{{ $r->reporter->name }}</td><td>{{ $r->created_at->format('d/m/Y') }}</td><td><x-status-badge :status="$r->status"/></td>
      <td class="text-nowrap">@if($r->status === 'pending')
        <form method="POST" action="{{ route('admin.reports.handle', [$r, 'ignore']) }}" class="d-inline">@csrf<button class="btn-s">Ignorer</button></form>
        @if(in_array($r->target_type, ['offer', 'review']))<form method="POST" action="{{ route('admin.reports.handle', [$r, 'hide']) }}" class="d-inline" data-confirm-title="Masquer le contenu ?" data-confirm-text="Le contenu signalé ne sera plus visible par les étudiants." data-confirm-ok="Masquer" data-confirm-danger="1">@csrf<button class="btn-s pr">Masquer</button></form>@endif
        <form method="POST" action="{{ route('admin.reports.handle', [$r, 'suspend']) }}" class="d-inline" data-confirm-title="Suspendre l'utilisateur ?" data-confirm-text="Le compte concerné par ce signalement sera suspendu." data-confirm-ok="Suspendre" data-confirm-danger="1">@csrf<button class="btn-s no">Suspendre</button></form>
      @else <span class="text-secondary small">Traité par {{ $r->handler?->name ?? '-' }}</span>@endif</td></tr>
    @empty
    <tr><td colspan="6"><div class="empty"><i class="bi bi-check2-circle"></i><p class="text-secondary mt-2 mb-0">Aucun signalement dans cette catégorie.</p></div></td></tr>
    @endforelse
  </tbody></table></div>
  {{ $reports->links() }}
</div>
@endsection
