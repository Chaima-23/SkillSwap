@extends('layouts.student')
@section('page', 'Signalements')
@section('content')
@php $current = old('target', $selected); @endphp
<div class="row g-4"><div class="col-lg-6"><form class="card-x" method="POST" action="{{ route('student.reports.store') }}"> @csrf<h2 class="h5">Signaler un contenu</h2>
  <label class="form-label" for="rt">Élément concerné</label>
  <select id="rt" name="target" class="form-select @error('target') is-invalid @enderror" required><option value="">Choisir…</option>
    <optgroup label="Offres">@foreach($offers as $o)<option value="offer:{{ $o->id }}" @selected($current === 'offer:'.$o->id)>{{ $o->title }}</option>@endforeach</optgroup>
    <optgroup label="Avis">@foreach($reviews as $r)<option value="review:{{ $r->id }}" @selected($current === 'review:'.$r->id)>Avis #{{ $r->id }} : {{ $r->booking->offer->title }}</option>@endforeach</optgroup>
    <optgroup label="Utilisateurs">@foreach($users as $u)<option value="user:{{ $u->id }}" @selected($current === 'user:'.$u->id)>{{ $u->name }}</option>@endforeach</optgroup></select>@error('target')<div class="invalid-feedback">{{ $message }}</div>@enderror
  <label class="form-label mt-2" for="rm">Motif</label><select id="rm" name="reason" class="form-select @error('reason') is-invalid @enderror" required><option value="">Choisir un motif</option>@foreach(['Contenu inapproprié', 'Information fausse', 'Comportement abusif', 'Spam'] as $reason)<option @selected(old('reason') === $reason)>{{ $reason }}</option>@endforeach</select>
  <label class="form-label mt-2" for="rd">Description</label><textarea id="rd" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required minlength="10">{{ old('description') }}</textarea>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
  <button class="btn-p mt-3">Envoyer le signalement</button></form></div>
  <div class="col-lg-6"><div class="card-x"><h2 class="h5">Mes signalements</h2>
    @forelse($reports as $r)<div class="tx"><span class="ic" style="background:var(--surf2);color:var(--p)"><i class="bi bi-flag"></i></span><div class="flex-grow-1"><strong>{{ $r->target_label }}</strong><div class="small text-secondary">{{ $r->reason }} · {{ $r->created_at->format('d/m/Y') }}</div></div><x-status-badge :status="$r->status"/></div>
    @empty<p class="text-secondary mb-0">Aucun signalement pour le moment.</p>@endforelse</div></div></div>
@endsection
