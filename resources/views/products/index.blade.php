@extends('layouts.app')

@section('title', 'Master Barang & Stok')
@section('page-title', 'Master Barang & Stok')
@section('page-subtitle', 'Pemisahan jelas antara stok barang Milik Kopma (HPP rata-rata) dan Barang Titipan (harga setor)')

@section('content')
    @php
        $canManage = auth()->user()?->isAdminKasir() ?? false;
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-4 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Barang Kopma Aktif</div>
                <div class="fs-4 fw-bold">{{ $summary['kopma_active'] }}</div>
            </div>
        </div>
        <div class="col-4 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Barang Titipan Aktif</div>
                <div class="fs-4 fw-bold">{{ $summary['titipan_active'] }}</div>
            </div>
        </div>
        <div class="col-4 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Stok Kritis Kopma</div>
                <div class="fs-4 fw-bold {{ $summary['low_stock_kopma'] > 0 ? 'text-danger' : '' }}">{{ $summary['low_stock_kopma'] }}</div>
            </div>
        </div>
    </div>

    <div class="uam-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <search class="flex-grow-1">
                <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-3">
                        <label for="q" class="form-label small fw-semibold mb-1">Cari Kode / Nama</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            class="form-control form-control-sm"
                            placeholder="Kode atau nama barang..."
                            spellcheck="false"
                            enterkeyhint="search"
                        >
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="ownership-filter" class="form-label small fw-semibold mb-1">Kepemilikan</label>
                        <select id="ownership-filter" name="ownership" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="{{ \App\Models\Product::OWNERSHIP_KOPMA }}" @selected($ownership === \App\Models\Product::OWNERSHIP_KOPMA)>Milik Kopma</option>
                            <option value="{{ \App\Models\Product::OWNERSHIP_TITIPAN }}" @selected($ownership === \App\Models\Product::OWNERSHIP_TITIPAN)>Titipan</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="category-filter" class="form-label small fw-semibold mb-1">Kategori</label>
                        <select id="category-filter" name="category_id" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected($categoryId === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="status-filter" class="form-label small fw-semibold mb-1">Status</label>
                        <select id="status-filter" name="status" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="active" @selected($status === 'active')>Aktif</option>
                            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                            <option value="low_stock" @selected($status === 'low_stock')>Stok Kritis</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="per-page-filter" class="form-label small fw-semibold mb-1">Per Halaman</label>
                        <select id="per-page-filter" name="per_page" class="form-select form-select-sm">
                            @foreach ([10, 15, 25, 50] as $size)
                                <option value="{{ $size }}" @selected(($perPage ?? 10) === $size)>{{ $size }} data</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-auto d-flex gap-2">
                        <button type="submit" class="btn btn-uam-primary btn-sm">
                            <i class="bi bi-search me-1" aria-hidden="true"></i>Filter
                        </button>
                        @if ($search !== '' || $ownership !== '' || $categoryId !== '' || $status !== '' || ($perPage ?? 10) !== 10)
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </search>

            @if ($canManage)
                <div>
                    <a href="{{ route('products.create') }}" class="btn btn-uam-cta">
                        <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>Tambah Barang
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Jenis</th>
                        <th scope="col" class="text-end">HPP / Harga Setor</th>
                        <th scope="col" class="text-end">Harga Jual</th>
                        <th scope="col" class="text-center">Stok</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $product->code }}</td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $product->name }}
                                </a>
                                <div class="small text-secondary">
                                    {{ $product->category?->name ?? 'Tanpa kategori' }}
                                    @if ($product->isTitipan() && $product->consignor)
                                        &middot; Penitip: {{ $product->consignor->name }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if ($product->isKopma())
                                    <span class="badge badge-uam-sage">Milik Kopma</span>
                                @else
                                    <span class="badge badge-uam-yellow">Titipan</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($product->isKopma())
                                    <div>Rp{{ number_format((float) $product->moving_average_cost, 0, ',', '.') }}</div>
                                    <div class="small text-secondary">HPP rata-rata</div>
                                @else
                                    <div>Rp{{ number_format((float) $product->consignment_price, 0, ',', '.') }}</div>
                                    <div class="small text-secondary">Harga setor</div>
                                @endif
                            </td>
                            <td class="text-end text-nowrap fw-semibold">
                                Rp{{ number_format((float) $product->selling_price, 0, ',', '.') }}
                            </td>
                            <td class="text-center text-nowrap">
                                <span class="fw-bold {{ $product->isLowStock() ? 'text-danger' : '' }}">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                                @if ($product->isKopma())
                                    <div class="small text-secondary">Min: {{ $product->min_stock }}</div>
                                @endif
                                @if ($product->isLowStock())
                                    <span class="badge badge-uam-orange">Kritis</span>
                                @endif
                            </td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                    @if ($canManage)
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah
                                        </a>
                                        <form method="POST" action="{{ route('products.toggle-status', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $product->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $product->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                Belum ada data barang yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('layouts.partials.pagination', ['paginator' => $products])
    </div>
@endsection

