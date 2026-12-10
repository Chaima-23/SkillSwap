
@php
    $nav = [
        ['student.dashboard', 'bi-grid-1x2', 'Tableau de bord'],
        ['student.profile', 'bi-person', 'Mon profil'],
        ['student.offers', 'bi-megaphone', 'Mes offres'],
        ['student.sessions', 'bi-calendar2-check', 'Mes séances'],
        ['student.booking', 'bi-plus-circle', 'Réserver'],
        ['student.credits', 'bi-coin', 'Mes crédits'],
        ['student.reviews', 'bi-star', 'Avis'],
        ['student.reports', 'bi-flag', 'Signalements']
    ];
@endphp

<aside class="offcanvas-lg offcanvas-start side" id="sideNav" tabindex="-1">

    <div class="d-flex justify-content-between align-items-center">
        <a href="{{ route('home') }}" class="logo">
            @include('partials.logo')
        </a>

        <button class="btn-close d-lg-none"
                data-bs-dismiss="offcanvas"
                aria-label="Fermer">
        </button>
    </div>

    @foreach($nav as $n)
        <a class="nl {{ request()->routeIs($n[0]) ? 'on' : '' }}"
           href="{{ route($n[0]) }}">
            <i class="bi {{ $n[1] }}"></i>
            {{ $n[2] }}
        </a>
    @endforeach

    {{-- Visible uniquement pour les modérateurs et les administrateurs --}}
    @can('moderation.manage')
        <a class="nl {{ request()->routeIs('admin.moderation') ? 'on' : '' }}"
           href="{{ route('admin.moderation') }}">
            <i class="bi bi-shield-check"></i>
            Modération
        </a>
    @endcan

    <div class="sep">Découvrir</div>

    <a class="nl" href="{{ route('offers.index') }}">
        <i class="bi bi-compass"></i>
        Explorer les offres
    </a>

    <div class="tip">
        <strong>1 h donnée = 1 crédit</strong>
        <br>
        Enseignez pour pouvoir apprendre.
    </div>

</aside>
