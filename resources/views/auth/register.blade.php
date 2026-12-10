@extends('layouts.app')
@section('title', 'Inscription | SkillSwap')
@section('bare')
<div class="auth">
  <aside class="auth-brand"><a href="{{ route('home') }}">@include('partials.logo', ['size' => 42])</a>
    <div><span class="coin mb-3" style="width:70px;height:70px;font-size:1.3rem">3 h</span><h2 style="font-size:2.6rem">3 crédits offerts pour commencer.</h2><p class="opacity-75 fs-5" style="max-width:26rem">Apprenez dès aujourd'hui, puis enseignez pour en gagner d'autres.</p></div>
    <span class="opacity-75">Sans argent, entre étudiants</span></aside>
  <div class="auth-form"><div style="width:100%;max-width:420px">
    <div class="d-flex justify-content-between align-items-center mb-4"><a href="{{ route('home') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Accueil</a>@include('partials.theme-toggle')</div>
    <h1 class="h2">Créer mon compte</h1><p class="text-secondary">Rejoignez la communauté SkillSwap.</p>
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <label class="form-label" for="name">Nom complet</label><input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required minlength="3">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <label class="form-label mt-3" for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <label class="form-label mt-3" for="pw">Mot de passe</label>
      <div class="input-group has-validation"><input type="password" id="pw" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required><button type="button" class="btn btn-outline-secondary" data-toggle-pw="#pw" aria-label="Afficher"><i class="bi bi-eye"></i></button>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
      <label class="form-label mt-3" for="pw2">Confirmer le mot de passe</label><input type="password" id="pw2" name="password_confirmation" class="form-control" minlength="8" required>
      <label class="form-label mt-3" for="skill">Une compétence que vous pouvez enseigner</label><input id="skill" name="skill" value="{{ old('skill') }}" class="form-control @error('skill') is-invalid @enderror" placeholder="Ex. : montage vidéo" required>@error('skill')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <button class="btn-p w-100 justify-content-center mt-4">S'inscrire</button>
    </form>
    <p class="text-center text-secondary mt-4">Déjà inscrit ? <a href="{{ route('login') }}">Connectez-vous</a></p>
  </div></div>
</div>
@endsection
