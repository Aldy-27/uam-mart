@extends('layouts.app')

@section('title', 'Detail Barang')
@section('page-title', $product->name)
@section('page-subtitle', 'Kode: '.$product->code.' — '.$product->ownershipLabel())

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-7">
            <div class="uam-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Informasi Barang</h2>
                    <div class="d-flex gap-2">
                        <span class="badge {{ $product->isKopma() ? 'badge-uam-sage' : 'badge-uam-yellow' }}">
                            {{ $product->ownershipLabel() }}
                        </span>
                        <span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4 text-secondary">Kode</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $product->code }}</dd>

                    <dt class="col-sm-4 text-secondary">Kategori</dt>
                    <dd class="col-sm-8">{{ $product->category?->name ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Satuan</dt>
                    <dd class="col-sm-8">{{ $product->unit }}</dd>

                    @if ($product->isTitipan())
                        <dt class="col-sm-4 text-secondary">Penitip</dt>
                        <dd class="col-sm-8">{{ $product->consignor?->name ?? '—' }}</dd>

                        <dt class="col-sm-4 text-secondary">Harga Setor</dt>
                        <dd class="col-sm-8">Rp{{ number_format((float) $product->consignment_price, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-secondary">Harga Jual</dt>
                        <dd class="col-sm-8 fw-semibold">Rp{{ number_format((float) $product->selling_price, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-secondary">Margin Tetap / Unit</dt>
                        <dd class="col-sm-8 fw-semibold text-success mb-0">
                            Rp{{ number_format($product->consignmentMargin(), 0, ',', '.') }}
                        </dd>
                    @else
                        <dt class="col-sm-4 text-secondary">Harga Beli Terakhir</dt>
                        <dd class="col-sm-8">Rp{{ number_format((float) $product->purchase_price, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-secondary">HPP Rata-rata Bergerak</dt>
                        <dd class="col-sm-8 fw-semibold">Rp{{ number_format((float) $product->moving_average_cost, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-secondary">Harga Jual</dt>
                        <dd class="col-sm-8 fw-semibold">Rp{{ number_format((float) $product->selling_price, 0, ',', '.') }}</dd>

                        <dt class="col-sm-4 text-secondary">Stok Minimum</dt>
                        <dd class="col-sm-8 mb-0">{{ $product->min_stock }} {{ $product->unit }}</dd>
                    @endif
                </dl>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
                    </a>
                    @if (auth()->user()?->isAdminKasir())
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-uam-primary btn-sm">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah Barang
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="uam-card p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Ringkasan Stok Saat Ini</h2>
                <div class="display-6 fw-bold {{ $product->isLowStock() ? 'text-danger' : '' }}">
                    {{ $product->stock }} <span class="fs-5 fw-normal text-secondary">{{ $product->unit }}</span>
                </div>
                @if ($product->isLowStock())
                    <div class="mt-2">
                        <span class="badge badge-uam-orange">Stok Kritis (&le; {{ $product->min_stock }} {{ $product->unit }})</span>
                    </div>
                @endif

                <hr>

                @if ($product->isKopma())
                    <div class="small text-secondary">Estimasi Nilai Persediaan Kopma</div>
                    <div class="fs-5 fw-bold">
                        Rp{{ number_format($product->stock * (float) $product->moving_average_cost, 0, ',', '.') }}
                    </div>
                @else
                    <div class="small text-secondary">
                        Barang titipan tidak masuk nilai persediaan Kopma dan tidak menggunakan HPP.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="uam-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">Mutasi Kartu Stok Terakhir</h2>
            <span class="badge badge-uam-sage">15 Terakhir</span>
        </div>

        @if ($recentMovements->isEmpty())
            <p class="small text-secondary mb-0">
                Belum ada riwayat mutasi stok untuk barang ini.
            </p>
        @else
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Sumber</th>
                            <th>No. Referensi</th>
                            <th class="text-center">Perubahan</th>
                            <th class="text-center">Saldo</th>
                            <th class="text-end">Biaya / Harga Setor</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentMovements as $movement)
                            <tr>
                                <td class="text-nowrap">{{ $movement->movement_date?->format('d/m/Y H:i') }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $movement->source_type)) }}</td>
                                <td>{{ $movement->reference_number ?? '—' }}</td>
                                <td class="text-center fw-semibold {{ $movement->quantity_change >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $movement->quantity_change >= 0 ? '+'.$movement->quantity_change : $movement->quantity_change }}
                                </td>
                                <td class="text-center">{{ $movement->stock_before }} &rarr; <strong>{{ $movement->stock_after }}</strong></td>
                                <td class="text-end">Rp{{ number_format((float) $movement->unit_cost, 0, ',', '.') }}</td>
                                <td>{{ $movement->creator?->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

