<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIM Kopma UAM Mart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $currentUser = auth()->user();
        $isAdminKasir = $currentUser?->isAdminKasir() ?? false;
    @endphp

    <div class="uam-shell">
        {{-- Desktop Sidebar --}}
        <aside class="uam-sidebar d-none d-lg-flex" aria-label="Navigasi utama">
            @include('layouts.partials.sidebar-content', [
                'isAdminKasir' => $isAdminKasir,
                'activeLowStockCount' => $activeLowStockCount ?? 0,
            ])
        </aside>

        {{-- Mobile Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start uam-sidebar d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom border-light border-opacity-25">
                <span class="fw-bold text-white" id="mobileSidebarLabel">
                    <i class="bi bi-shop-window me-2"></i>UAM Mart
                </span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column">
                @include('layouts.partials.sidebar-content', [
                    'isAdminKasir' => $isAdminKasir,
                    'activeLowStockCount' => $activeLowStockCount ?? 0,
                    'hideBrand' => true,
                ])
            </div>
        </div>

        <div class="uam-main">
            <header class="uam-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm d-lg-none"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar"
                        aria-controls="mobileSidebar"
                        aria-label="Buka menu navigasi"
                    >
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <p class="small text-secondary mb-0">@yield('page-subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span
                        class="badge rounded-pill {{ ($activeLowStockCount ?? 0) > 0 ? 'badge-uam-orange' : 'badge-uam-sage' }} px-3 py-2"
                        title="Notifikasi stok rendah barang Kopma"
                    >
                        <i class="bi bi-bell-fill me-1" aria-hidden="true"></i>
                        Stok Kritis: {{ $activeLowStockCount ?? 0 }}
                    </span>

                    <div class="dropdown">
                        <button
                            type="button"
                            class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            <i class="bi bi-person-circle fs-5 text-secondary" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline text-start">
                                <span class="d-block lh-1 fw-semibold small">{{ $currentUser?->name }}</span>
                                <span class="d-block lh-1 text-secondary" style="font-size: 0.72rem;">{{ $currentUser?->roleLabel() }}</span>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-semibold small">{{ $currentUser?->name }}</div>
                                <div class="text-secondary small">{{ $currentUser?->email }}</div>
                                <span class="badge badge-uam-yellow mt-1">{{ $currentUser?->roleLabel() }}</span>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2">
                                        <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="status">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pesan"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 py-3 border-top bg-white small text-secondary d-flex flex-wrap justify-content-between gap-2">
                <span>SIM Kopma — <strong>UAM Mart</strong></span>
                <span>Role aktif: <strong>{{ $currentUser?->roleLabel() }}</strong></span>
            </footer>
        </div>
    </div>
</body>
</html>

