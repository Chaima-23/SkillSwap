<nav class="nav-glass navbar navbar-expand-lg py-2">
  <div class="container">
    <a href="{{ route('home') }}" class="navbar-brand m-0">@include('partials.logo')</a>
    <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu"><i class="bi bi-list fs-2"></i></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-lg-auto my-3 my-lg-0 gap-lg-1">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('offers.*') ? 'active' : '' }}" href="{{ route('offers.index') }}">Offres</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#comment">Comment ça marche</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#categories">Catégories</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        @include('partials.theme-toggle')
        @auth
          <a href="{{ route('dashboard') }}" class="btn-o">Mon espace</a>
          <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf<button class="btn-p">Déconnexion</button></form>
        @else
          <a href="{{ route('login') }}" class="btn-o">Connexion</a>
          <a href="{{ route('register') }}" class="btn-p">Inscription</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
