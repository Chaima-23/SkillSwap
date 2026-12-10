@extends('layouts.student')
@section('page', 'Réserver une séance')
@section('content')
<div class="row g-4"><div class="col-lg-7"><form class="card-x" method="POST" action="{{ route('student.bookings.store') }}" data-credits="{{ auth()->user()->credits }}">@csrf
  <label class="form-label" for="bo">Compétence à apprendre</label>
  <select id="bo" name="offer_id" class="form-select @error('offer_id') is-invalid @enderror" required data-cost-select><option value="">Choisir une offre</option>@foreach($offers as $o)<option value="{{ $o->id }}" data-cost="{{ $o->duration }}" @selected(old('offer_id', $selected) == $o->id)>{{ $o->title }} ({{ $o->user->name }}, {{ $o->duration }} h)</option>@endforeach</select>@error('offer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  <div class="row g-2 mt-1"><div class="col-6"><label class="form-label" for="bd">Date</label><input type="date" id="bd" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" class="form-control @error('date') is-invalid @enderror" required>@error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-6"><label class="form-label" for="bh">Heure</label><input type="time" id="bh" name="time" value="{{ old('time') }}" class="form-control @error('time') is-invalid @enderror" required>@error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
  <label class="form-label mt-2" for="bm">Mode</label><select id="bm" name="mode" class="form-select"><option value="online">En ligne (l'enseignant vous envoie un lien Zoom)</option><option value="campus" @selected(old('mode') === 'campus')>Campus (bibliothèque)</option></select>
  <label class="form-label mt-2" for="bg">Message</label><textarea id="bg" name="message" rows="3" class="form-control">{{ old('message') }}</textarea>
  <div class="alert alert-warning d-none mt-3" id="bLow"><i class="bi bi-exclamation-triangle"></i> <strong>Solde insuffisant.</strong> Enseignez pour gagner des crédits.</div>
  <button class="btn-p mt-3" id="bBtn">Envoyer la demande</button></form></div>
  <div class="col-lg-5"><div class="card-x text-center"><span class="coin mb-2" style="width:70px;height:70px;font-size:1.2rem">{{ auth()->user()->credits }} h</span><h2 class="h5">Votre solde</h2><p class="text-secondary mb-0">Le coût est débité seulement quand l'enseignant confirme la séance.</p></div></div></div>
@endsection
