<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'SkillSwap | Échangez vos compétences')</title>
  <script>
    // Thème appliqué avant l'affichage (évite le flash)
    (function(){var t;try{t=localStorage.getItem('ss_theme')}catch(e){}
    t=t||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');
    document.documentElement.dataset.theme=t;document.documentElement.dataset.bsTheme=t;})();
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/skillswap.css') }}" rel="stylesheet">
</head>
<body>
@hasSection('bare')
  @yield('bare')
@else
  @include('partials.navbar')
  <main>@yield('content')</main>
  @include('partials.footer')
@endif
@include('partials.flash-messages')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
