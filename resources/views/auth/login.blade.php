@extends('layouts.app')
@section('title', 'Connexion | SkillSwap')
@section('bare')
<div class="auth">
  <aside class="auth-brand"><a href="{{ route('home') }}">@include('partials.logo', ['size' => 42])</a>
    <div><h2 style="font-size:2.6rem">Content de vous revoir.</h2><p class="opacity-75 fs-5" style="max-width:26rem">Vos séances, vos crédits et vos prochains échanges vous attendent.</p></div>
    <span class="opacity-75">1 heure donnée = 1 crédit gagné</span></aside>
  <div class="auth-form"><div style="width:100%;max-width:400px">
    <div class="d-flex justify-content-between align-items-center mb-4"><a href="{{ route('home') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Accueil</a>@include('partials.theme-toggle')</div>
    <h1 class="h2">Connexion</h1><p class="text-secondary">Étudiants et administrateur se connectent ici.</p>
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <label class="form-label" for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="vous@exemple.tn" required autofocus>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <label class="form-label mt-3" for="pw">Mot de passe</label>
      <div class="input-group"><input type="password" id="pw" name="password" class="form-control" required><button type="button" class="btn btn-outline-secondary" data-toggle-pw="#pw" aria-label="Afficher"><i class="bi bi-eye"></i></button></div>
      <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Se souvenir de moi</label></div>
        <a href="{{ route('password.request') }}" class="small">Mot de passe oublié ?</a>
      </div>
      <button class="btn-p w-100 justify-content-center mt-4">Se connecter</button>
    </form>
    <p class="text-center text-secondary mt-4">Pas de compte ? <a href="{{ route('register') }}">Inscrivez-vous</a></p>
  </div></div>
</div>
@endsection
