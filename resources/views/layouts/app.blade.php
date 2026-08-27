<!doctype html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta name='csrf-token' content='{{ csrf_token() }}'>
    <title>@yield('title', 'Dashboard') - Sertipikat Tracker</title>
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class='page'>
    <aside class='navbar navbar-vertical navbar-expand-lg sidebar-desktop d-none d-lg-flex' data-bs-theme='dark'>
        <div class='container-fluid'>
            <h1 class='navbar-brand navbar-brand-autodark'>
                <a href='{{ route('dashboard') }}' class='text-decoration-none text-white'><i class='ti ti-certificate me-2'></i>Sertipikat Tracker</a>
            </h1>
            <div class='navbar-collapse'>@include('layouts.partials.sidebar-menu')</div>
        </div>
    </aside>

    <aside class='offcanvas offcanvas-start sidebar-mobile' data-bs-theme='dark' tabindex='-1' id='mobile-sidebar' aria-labelledby='mobile-sidebar-label'>
        <div class='offcanvas-header border-bottom border-secondary'>
            <h2 class='offcanvas-title text-white' id='mobile-sidebar-label'><i class='ti ti-certificate me-2'></i>Sertipikat Tracker</h2>
            <button type='button' class='btn-close btn-close-white' data-bs-dismiss='offcanvas' aria-label='Tutup menu'></button>
        </div>
        <div class='offcanvas-body p-0'>@include('layouts.partials.sidebar-menu')</div>
    </aside>

    <div class='page-wrapper'>
        <header class='navbar navbar-expand-md d-print-none'>
            <div class='container-xl'>
                <button class='btn btn-icon btn-ghost-secondary d-lg-none' type='button' data-bs-toggle='offcanvas' data-bs-target='#mobile-sidebar' aria-controls='mobile-sidebar' aria-label='Buka menu'>
                    <i class='ti ti-menu-2 fs-2'></i>
                </button>
                <button class='btn btn-icon btn-ghost-secondary d-none d-lg-inline-flex' type='button' data-sidebar-toggle aria-label='Ciutkan sidebar' aria-expanded='true' title='Ciutkan sidebar'>
                    <i class='ti ti-layout-sidebar-left-collapse fs-2' data-sidebar-toggle-icon></i>
                </button>
                <div class='navbar-nav flex-row order-md-last ms-auto align-items-center gap-2'>
                    <button class='btn btn-icon btn-ghost-secondary' type='button' data-theme-toggle title='Ubah tema'><i class='ti ti-sun-high fs-2'></i></button>
                    <span class='d-none d-sm-inline text-secondary'>{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <div class='page-header d-print-none'>
            <div class='container-xl'>
                <div class='row g-2 align-items-center'>
                    <div class='col'><div class='page-pretitle'>Sertipikat Tracker</div><h2 class='page-title'>@yield('title')</h2></div>
                    @yield('actions')
                </div>
            </div>
        </div>
        <div class='page-body'><div class='container-xl'>@yield('content')</div></div>
    </div>
</div>

<div class='modal modal-blur fade' id='logout-modal' tabindex='-1' aria-labelledby='logout-modal-label' aria-hidden='true'>
    <div class='modal-dialog modal-sm modal-dialog-centered'>
        <div class='modal-content'>
            <div class='modal-body text-center py-4'>
                <span class='avatar avatar-lg bg-danger-lt text-danger rounded-circle mb-3'><i class='ti ti-logout fs-1'></i></span>
                <h2 id='logout-modal-label'>Keluar dari aplikasi?</h2>
                <p class='text-secondary mb-0'>Anda harus login kembali untuk mengakses dashboard.</p>
            </div>
            <div class='modal-footer'>
                <div class='w-100'>
                    <div class='row'>
                        <div class='col'><button type='button' class='btn w-100' data-bs-dismiss='modal'>Batal</button></div>
                        <div class='col'>
                            <form action='{{ route('logout') }}' method='post'>
                                @csrf
                                <button class='btn btn-danger w-100' type='submit'><i class='ti ti-logout me-1'></i>Ya, keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if (session('success') || session('error'))
    <div class='position-fixed top-50 start-50 translate-middle z-3 app-alert-wrapper'>
        <div class='alert alert-{{ session('success') ? 'success' : 'danger' }} alert-dismissible shadow-lg alert-floating app-alert' role='alert'>
            <div class='d-flex align-items-center'>
                <span class='avatar avatar-lg bg-{{ session('success') ? 'success' : 'danger' }} text-white rounded-circle flex-shrink-0 me-3'>
                    <i class='ti ti-{{ session('success') ? 'check' : 'alert-triangle' }} fs-1'></i>
                </span>
                <div>
                    <h3 class='mb-1'>{{ session('success') ? 'Berhasil' : 'Terjadi Kesalahan' }}</h3>
                    <div>{{ session('success') ?? session('error') }}</div>
                </div>
            </div>
            <button class='btn-close' data-bs-dismiss='alert' aria-label='Tutup'></button>
        </div>
    </div>
@endif
</body>
</html>
