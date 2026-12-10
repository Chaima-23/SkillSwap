@extends('layouts.student')
@section('page', 'Mon profil')
@section('content')
<div class="row g-4"><div class="col-lg-4"><div class="card-x text-center"><span class="av mb-2" style="--c:{{ $user->color }};width:88px;height:88px;font-size:1.8rem">{{ $user->initials }}</span><h2 class="h5 mb-0">{{ $user->name }}</h2><p class="text-secondary">{{ $user->field_of_study ?? 'Filière non renseignée' }}</p>
    @if($reviewsCount)<x-rating-stars :rating="$rating" :count="$reviewsCount"/>@else<span class="text-secondary small">Pas encore d'avis</span>@endif</div></div>
  <div class="col-lg-8">
    <form class="card-x mb-3" method="POST" action="{{ route('student.profile.update') }}">@csrf @method('PUT')<h2 class="h5">Informations personnelles</h2>
      <div class="row g-2"><div class="col-md-6"><label class="form-label" for="pn">Nom complet</label><input id="pn" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label" for="pe">Email</label><input id="pe" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
      <label class="form-label mt-2" for="pf">Filière</label><input id="pf" name="field_of_study" class="form-control" value="{{ old('field_of_study', $user->field_of_study) }}">
      <label class="form-label mt-2" for="pb">Présentation</label><textarea id="pb" name="bio" rows="3" class="form-control">{{ old('bio', $user->bio) }}</textarea><button class="btn-p mt-3">Enregistrer</button></form>
    @foreach([['teach', 'Compétences que j\'enseigne', $taught], ['learn', 'Compétences que je souhaite apprendre', $learned]] as [$type, $title, $skills])
    <div class="card-x mb-3"><h2 class="h5">{{ $title }}</h2>
      <div>@forelse($skills as $skill)<form method="POST" action="{{ route('student.skills.destroy', $skill) }}" class="d-inline">@csrf @method('DELETE')<span class="tag">{{ $skill->name }}<button aria-label="Retirer {{ $skill->name }}">×</button></span></form>@empty<span class="text-secondary small">Aucune compétence.</span>@endforelse</div>
      <form method="POST" action="{{ route('student.skills.store') }}" class="d-flex gap-2 mt-2">@csrf<input type="hidden" name="type" value="{{ $type }}"><input name="name" class="form-control" placeholder="Ajouter une compétence" required maxlength="100"><button class="btn-o">Ajouter</button></form></div>
    @endforeach</div></div>
@endsection
