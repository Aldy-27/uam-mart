@extends('layouts.app')

@section('title', 'Master Penitip')
@section('page-title', 'Master Penitip')
@section('page-subtitle', 'Daftar mitra pemilik barang titipan (konsinyasi) — terpisah dari Vendor PO')

@section('content')
    @php
        $canManage = auth()->user()?->isAdminKasir() ?? false;
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Penitip Aktif</div>
                <div class="fs-4 fw-bold">{{ $summary['active'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Penitip Nonaktif</div>
                <div class="fs-4 fw-bold text-secondary">{{ $summary['inactive'] }}</div>
            </div>
        </div>
    </div>

    <div class="uam-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <search class="flex-grow-1">
                <form method="GET" action="{{ route('consignors.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="q" class="form-label small fw-semibold mb-1">Cari Nama / Kode / WhatsApp</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            class="form-control form-control-sm"
                            placeholder="Ketik kata kunci penitip..."
                            spellcheck="false"
                            enterkeyhint="search"
                        >
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="status-filter" class="form-label small fw-semibold mb-1">Status</label>
                        <select id="status-filter" name="status" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="active" @selected($status === 'active')>Aktif</option>
                            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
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
                        @if ($search !== '' || $status !== '' || ($perPage ?? 10) !== 10)
                            <a href="{{ route('consignors.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </search>

            @if ($canManage)
                <div>
                    <a href="{{ route('consignors.create') }}" class="btn btn-uam-cta">
                        <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>Tambah Penitip
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Penitip</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col" class="text-center">Produk Titipan</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($consignors as $consignor)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $consignor->code ?? '—' }}</td>
                            <td>
                                <a href="{{ route('consignors.show', $consignor) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $consignor->name }}
                                </a>
                                @if ($consignor->address)
                                    <div class="small text-secondary text-truncate" style="max-width: 300px;">{{ $consignor->address }}</div>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $consignor->whatsapp ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge badge-uam-yellow">{{ $consignor->products_count }}</span>
                            </td>
                            <td>
                                @if ($consignor->is_active)
                                    <span class="badge text-bg-success">
                                        <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge text-bg-secondary">
                                        <i class="bi bi-slash-circle me-1" aria-hidden="true"></i>Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('consignors.show', $consignor) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                    @if ($canManage)
                                        <a href="{{ route('consignors.edit', $consignor) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah
                                        </a>
                                        <form method="POST" action="{{ route('consignors.toggle-status', $consignor) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $consignor->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $consignor->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Belum ada data penitip.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('layouts.partials.pagination', ['paginator' => $consignors])
    </div>
@endsection

