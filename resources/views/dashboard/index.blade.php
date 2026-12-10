@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan operasional dan pemantauan SIM Kopma UAM Mart')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="uam-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-secondary fw-semibold">Penjualan Hari Ini</div>
                        <div class="fs-4 fw-bold mt-1">Rp{{ number_format($stats['today_sales_total'], 0, ',', '.') }}</div>
                        <div class="small text-secondary mt-1">{{ $stats['today_sales_count'] }} transaksi selesai</div>
                    </div>
                    <span class="uam-stat-icon" style="background-color: var(--uam-sage-soft); color: var(--uam-sage-deeper);">
                        <i class="bi bi-cash-stack" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="uam-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-secondary fw-semibold">Stok Kritis Kopma</div>
                        <div class="fs-4 fw-bold mt-1">{{ $stats['active_low_stock_count'] }}</div>
                        <div class="small text-secondary mt-1">Dari {{ $stats['active_products_count'] }} barang aktif</div>
                    </div>
                    <span class="uam-stat-icon" style="background-color: #FDECE0; color: var(--uam-ink);">
                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="uam-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-secondary fw-semibold">PO Status Dikirim</div>
                        <div class="fs-4 fw-bold mt-1">{{ $stats['sent_po_count'] }}</div>
                        <div class="small text-secondary mt-1">Menunggu penerimaan GRN</div>
                    </div>
                    <span class="uam-stat-icon" style="background-color: #FEF6DA; color: var(--uam-ink);">
                        <i class="bi bi-truck" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="uam-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="small text-secondary fw-semibold">Hak Penitip Belum Disetor</div>
                        <div class="fs-4 fw-bold mt-1">Rp{{ number_format($stats['unsettled_consignment_payable'], 0, ',', '.') }}</div>
                        <div class="small text-secondary mt-1">Akumulasi penjualan titipan</div>
                    </div>
                    <span class="uam-stat-icon" style="background-color: var(--uam-sage-soft); color: var(--uam-sage-deeper);">
                        <i class="bi bi-wallet2" aria-hidden="true"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="uam-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">GRN Terbaru</h2>
                    <span class="badge badge-uam-sage">5 Terakhir</span>
                </div>

                @if ($latestGrns->isEmpty())
                    <p class="text-secondary small mb-0">
                        Belum ada dokumen penerimaan barang (GRN). Fitur GRN akan aktif di Fase 3.
                    </p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No. GRN</th>
                                    <th>Vendor</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestGrns as $grn)
                                    <tr>
                                        <td class="fw-semibold">{{ $grn->grn_number }}</td>
                                        <td>{{ $grn->vendor?->name }}</td>
                                        <td>{{ $grn->received_date?->format('d/m/Y') }}</td>
                                        <td class="text-end">Rp{{ number_format((float) $grn->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="uam-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Akses Cepat &amp; Status Fase</h2>
                    <span class="badge badge-uam-yellow">{{ $user->roleLabel() }}</span>
                </div>

                <p class="small text-secondary mb-3">
                    @if ($user->isAdminKasir())
                        Anda masuk sebagai <strong>Admin / Kasir</strong> dengan akses operasional penuh.
                    @else
                        Anda masuk sebagai <strong>Pemilik</strong> dengan akses pemantauan dashboard, data master, dan laporan (hanya baca).
                    @endif
                </p>

                <div class="d-grid gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-uam-primary text-start d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-box-seam me-2" aria-hidden="true"></i>Master Barang &amp; Stok</span>
                        <span class="badge bg-white text-dark">{{ $stats['active_products_count'] }} aktif</span>
                    </a>
                    <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-truck me-2" aria-hidden="true"></i>Master Vendor</span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('consignors.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-person-badge me-2" aria-hidden="true"></i>Master Penitip</span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                    @if ($user->isAdminKasir())
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary text-start d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-people me-2" aria-hidden="true"></i>Kelola Akun Pengguna</span>
                            <span class="badge badge-uam-sage">{{ $stats['active_users_count'] }} aktif</span>
                        </a>
                    @endif
                </div>

                @if ($lowStockItems->isNotEmpty())
                    <hr>
                    <h3 class="h6 fw-bold mb-2">Barang Kopma Stok Kritis</h3>
                    <ul class="list-group list-group-flush small">
                        @foreach ($lowStockItems as $notif)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span>{{ $notif->product?->name }}</span>
                                <span class="badge badge-uam-orange">
                                    {{ $notif->current_stock }} / min {{ $notif->min_stock }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection

