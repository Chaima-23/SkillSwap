@extends('layouts.app')
@section('title', 'Nouveau mot de passe | SkillSwap')
@section('bare')
<div class="auth">
  <aside class="auth-brand"><a href="{{ route('home') }}">@include('partials.logo', ['size' => 42])</a>
    <div><h2 style="font-size:2.6rem">Un nouveau départ.</h2><p class="opacity-75 fs-5" style="max-width:26rem">Choisissez un mot de passe solide : au moins 8 caractères.</p></div>
    <span class="opacity-75">1 heure donnée = 1 crédit gagné</span></aside>
  <div class="auth-form"><div style="width:100%;max-width:400px">
    <div class="d-flex justify-content-between align-items-center mb-4"><a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Connexion</a>@include('partials.theme-toggle')</div>
    <h1 class="h2">Nouveau mot de passe</h1>
    <p class="text-secondary">Saisissez votre adresse e-mail puis votre nouveau mot de passe.</p>

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $request->route('token') }}">

      <label class="form-label" for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror

      <label class="form-label mt-3" for="pw">Nouveau mot de passe</label>
      <div class="input-group has-validation"><input type="password" id="pw" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required><button type="button" class="btn btn-outline-secondary" data-toggle-pw="#pw" aria-label="Afficher"><i class="bi bi-eye"></i></button>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

      <label class="form-label mt-3" for="pw2">Confirmer le mot de passe</label>
      <input type="password" id="pw2" name="password_confirmation" class="form-control" minlength="8" required>

      <button class="btn-p w-100 justify-content-center mt-4">Enregistrer le mot de passe</button>
    </form>
  </div></div>
</div>
@endsection
