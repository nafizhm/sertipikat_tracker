<ul class='navbar-nav pt-lg-3'>
    <li class='nav-item'>
        <a class='nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}' href='{{ route('dashboard') }}'>
            <span class='nav-link-icon'><i class='ti ti-home'></i></span>
            <span class='nav-link-title'>Dashboard</span>
        </a>
    </li>
    <li class='nav-item'>
        <a class='nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}' href='{{ route('pengguna.index') }}'>
            <span class='nav-link-icon'><i class='ti ti-users'></i></span>
            <span class='nav-link-title'>Pengguna</span>
        </a>
    </li>
    <li class='nav-item'>
        <a class='nav-link {{ request()->routeIs('data-sertipikat.*') ? 'active' : '' }}' href='{{ route('data-sertipikat.index') }}'>
            <span class='nav-link-icon'><i class='ti ti-certificate'></i></span>
            <span class='nav-link-title'>Data Sertipikat</span>
        </a>
    </li>
    <li class='nav-item'>
        <a class='nav-link {{ request()->routeIs('lokasi-pihak.*') ? 'active' : '' }}' href='{{ route('lokasi-pihak.index') }}'>
            <span class='nav-link-icon'><i class='ti ti-map-pin'></i></span>
            <span class='nav-link-title'>Lokasi / Pihak</span>
        </a>
    </li>
    <li class='nav-item'>
        <a class='nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}' href='{{ route('riwayat.index') }}'>
            <span class='nav-link-icon'><i class='ti ti-history'></i></span>
            <span class='nav-link-title'>Riwayat</span>
        </a>
    </li>
    <li class='nav-item mt-auto pt-3'>
        <button class='nav-link sidebar-logout w-100' type='button' data-logout-trigger>
            <span class='nav-link-icon'><i class='ti ti-logout'></i></span>
            <span class='nav-link-title'>Keluar</span>
        </button>
    </li>
</ul>
