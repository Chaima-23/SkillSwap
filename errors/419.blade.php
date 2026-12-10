@extends('layouts.app')
@section('title', 'Page expirée | SkillSwap')
@section('content')
<div class="container py-5 text-center" style="max-width:560px">
  <i class="bi bi-hourglass-split" style="font-size:3rem"></i>
  <h1 class="h2 mt-3">Page expirée</h1>
  <p class="text-secondary">Votre session a expiré. Rechargez la page puis recommencez.</p>
  <a href="{{ route('home') }}" class="btn-p">Retour à l'accueil</a>
</div>
@endsection
