<footer class="site">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5"><a href="{{ route('home') }}">@include('partials.logo')</a>
        <p class="text-secondary mt-3" style="max-width:26rem">La plateforme où les étudiants s'échangent des compétences. Une heure enseignée, un crédit gagné. Sans argent.</p></div>
      <div class="col-6 col-lg-3"><h6>Plateforme</h6><ul class="list-unstyled d-grid gap-2 mt-3">
        <li><a href="{{ route('offers.index') }}">Toutes les offres</a></li><li><a href="{{ route('home') }}#comment">Comment ça marche</a></li><li><a href="{{ route('register') }}">Créer un compte</a></li></ul></div>
      <div class="col-6 col-lg-4"><h6>Rejoindre</h6><p class="text-secondary mt-3 mb-2">3 crédits offerts à l'inscription.</p><a href="{{ route('register') }}" class="btn-p">Commencer</a></div>
    </div>
    <div class="d-flex justify-content-between flex-wrap gap-2 text-secondary small mt-5 pt-3 border-top" style="border-color:var(--line)!important">
      <span>© {{ date('Y') }} SkillSwap. Projet académique.</span><span>1 heure donnée = 1 crédit gagné</span>
    </div>
  </div>
</footer>
