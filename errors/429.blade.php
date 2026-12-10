@extends('layouts.app')
@section('title', 'Trop de tentatives | SkillSwap')
@section('content')
<div class="container py-5 text-center" style="max-width:560px">
  <i class="bi bi-speedometer2" style="font-size:3rem"></i>
  <h1 class="h2 mt-3">Trop de tentatives</h1>
  <p class="text-secondary">Veuillez patienter un instant avant de réessayer.</p>
  <a href="{{ route('home') }}" class="btn-p">Retour à l'accueil</a>
</div>
@endsection
