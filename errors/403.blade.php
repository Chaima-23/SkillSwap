@extends('layouts.app')
@section('title', 'Accès refusé | SkillSwap')
@section('content')
<div class="container py-5 text-center" style="max-width:560px">
  <i class="bi bi-shield-lock" style="font-size:3rem"></i>
  <h1 class="h2 mt-3">Accès refusé</h1>
  <p class="text-secondary">Vous n'avez pas le droit d'accéder à cette page.</p>
  <a href="{{ route('home') }}" class="btn-p">Retour à l'accueil</a>
</div>
@endsection
