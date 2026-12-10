
<aside class="offcanvas-lg offcanvas-start side"
       id="sideNav"
       tabindex="-1">

    <div class="d-flex justify-content-between align-items-center">

        <a href="{{ route('admin.dashboard') }}" class="logo wm">
            Skill<b>Swap</b>
            <span class="admin-tag">ADMIN</span>
        </a>

        <button class="btn-close d-lg-none"
                data-bs-dismiss="offcanvas"
                aria-label="Fermer">
        </button>

    </div>

    <div class="sep">MENU PRINCIPAL</div>

    @can('dashboard.view')
        <a href="{{ route('admin.dashboard') }}"
           class="nl {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">
            <i class="bi bi-grid"></i>
            Tableau de bord
        </a>
    @endcan

    @can('user.manage')
        <a href="{{ route('admin.users') }}"
           class="nl {{ request()->routeIs('admin.users') ? 'on' : '' }}">
            <i class="bi bi-people"></i>
            Utilisateurs
        </a>
    @endcan

    @can('moderation.manage')
        <a href="{{ route('admin.moderation') }}"
           class="nl {{ request()->routeIs('admin.moderation') ? 'on' : '' }}">
            <i class="bi bi-shield-check"></i>
            Modération
        </a>
    @endcan

    @can('report.handle')
        <a href="{{ route('admin.reports') }}"
           class="nl {{ request()->routeIs('admin.reports') ? 'on' : '' }}">
            <i class="bi bi-flag"></i>
            Signalements
            @if($pendingReports)
                <span class="cnt">{{ $pendingReports }}</span>
            @endif
        </a>
    @endcan

    @can('category.manage')
        <a href="{{ route('admin.categories') }}"
           class="nl {{ request()->routeIs('admin.categories') ? 'on' : '' }}">
            <i class="bi bi-tags"></i>
            Catégories
        </a>
    @endcan

    @can('role.manage')
        <a href="{{ route('admin.roles.index') }}"
           class="nl {{ request()->routeIs('admin.roles.*') ? 'on' : '' }}">
            <i class="bi bi-key"></i>
            Rôles et droits
        </a>
    @endcan

    <div class="sep">AUTRES</div>

    <a href="{{ route('home') }}" class="nl">
        <i class="bi bi-house"></i>
        Retour au site
    </a>

    <div class="tip">
        <strong>SkillSwap Admin</strong>
        <p class="small mb-0 mt-2">
            Gérez les utilisateurs et assurez
            le bon fonctionnement de la plateforme.
        </p>
    </div>

</aside>
