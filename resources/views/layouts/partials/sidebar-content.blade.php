@unless ($hideBrand ?? false)
    <div class="uam-brand">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: var(--uam-yellow); color: var(--uam-ink);">
                <i class="bi bi-shop-window fs-5" aria-hidden="true"></i>
            </span>
            <div>
                <div class="fw-bold lh-sm">SIM Kopma</div>
                <div class="small text-white-50 lh-sm">UAM Mart</div>
            </div>
        </div>
    </div>
@endunless

<nav class="flex-grow-1 overflow-y-auto pb-4" aria-label="Menu modul">
    <div class="uam-nav-section">Utama</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
        </li>
        @if ($isAdminKasir)
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Manajemen User</span>
                </a>
            </li>
        @endif
    </ul>

    <div class="uam-nav-section">Master &amp; Persediaan</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}" href="{{ route('vendors.index') }}">
                <i class="bi bi-truck" aria-hidden="true"></i>
                <span>Master Vendor</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('consignors.*') ? 'active' : '' }}" href="{{ route('consignors.index') }}">
                <i class="bi bi-person-badge" aria-hidden="true"></i>
                <span>Master Penitip</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                <i class="bi bi-tags" aria-hidden="true"></i>
                <span>Kategori Barang</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
                <span>Barang &amp; Stok</span>
            </a>
        </li>
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                <span>Stock Opname <small class="ms-1 opacity-75">(Fase 4)</small></span>
            </span>
        </li>
    </ul>

    <div class="uam-nav-section">Pembelian</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                <span>Purchase Order <small class="ms-1 opacity-75">(Fase 3)</small></span>
            </span>
        </li>
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-inbox" aria-hidden="true"></i>
                <span>GRN &amp; Master GRN <small class="ms-1 opacity-75">(Fase 3)</small></span>
            </span>
        </li>
        @if ($isAdminKasir)
            <li class="nav-item">
                <span class="nav-link disabled" aria-disabled="true">
                    <i class="bi bi-bag-plus" aria-hidden="true"></i>
                    <span>Pembelian Langsung <small class="ms-1 opacity-75">(Fase 3)</small></span>
                </span>
            </li>
        @endif
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-arrow-return-left" aria-hidden="true"></i>
                <span>Retur Vendor <small class="ms-1 opacity-75">(Fase 3)</small></span>
            </span>
        </li>
    </ul>

    <div class="uam-nav-section">Barang Titipan</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>
                <span>Penerimaan Titipan <small class="ms-1 opacity-75">(Fase 5)</small></span>
            </span>
        </li>
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-box-arrow-up" aria-hidden="true"></i>
                <span>Retur Titipan <small class="ms-1 opacity-75">(Fase 5)</small></span>
            </span>
        </li>
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-cash-coin" aria-hidden="true"></i>
                <span>Setoran Penitip <small class="ms-1 opacity-75">(Fase 7)</small></span>
            </span>
        </li>
    </ul>

    @if ($isAdminKasir)
        <div class="uam-nav-section">Penjualan Kasir</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <span class="nav-link disabled" aria-disabled="true">
                    <i class="bi bi-cart4" aria-hidden="true"></i>
                    <span>POS / Kasir <small class="ms-1 opacity-75">(Fase 6)</small></span>
                </span>
            </li>
            <li class="nav-item">
                <span class="nav-link disabled" aria-disabled="true">
                    <i class="bi bi-x-octagon" aria-hidden="true"></i>
                    <span>Void &amp; Retur Pembeli <small class="ms-1 opacity-75">(Fase 6)</small></span>
                </span>
            </li>
        </ul>
    @endif

    <div class="uam-nav-section">Monitoring &amp; Laporan</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <span class="nav-link disabled" aria-disabled="true">
                <i class="bi bi-graph-up" aria-hidden="true"></i>
                <span>Laporan <small class="ms-1 opacity-75">(Fase 7)</small></span>
            </span>
        </li>
        <li class="nav-item">
            <span class="nav-link disabled d-flex justify-content-between align-items-center" aria-disabled="true">
                <span>
                    <i class="bi bi-bell me-2" aria-hidden="true"></i>Notifikasi Stok
                </span>
                @if (($activeLowStockCount ?? 0) > 0)
                    <span class="badge rounded-pill badge-uam-orange">{{ $activeLowStockCount }}</span>
                @endif
            </span>
        </li>
    </ul>
</nav>

