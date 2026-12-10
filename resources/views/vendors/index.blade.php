@extends('layouts.app')

@section('title', 'Master Vendor & Penitip')
@section('page-title', 'Master Vendor & Penitip')
@section('page-subtitle', 'Kelola pemasok barang Kopma (Vendor) dan mitra barang titipan (Penitip) secara terpisah')

@section('content')
    @php
        $canManage = auth()->user()?->isAdminKasir() ?? false;
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Vendor Aktif</div>
                <div class="fs-4 fw-bold">{{ $summary['vendor_active'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="uam-card p-3">
                <div class="small text-secondary fw-semibold">Penitip Aktif</div>
                <div class="fs-4 fw-bold">{{ $summary['penitip_active'] }}</div>
            </div>
        </div>
    </div>

    <div class="uam-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <search class="flex-grow-1">
                <form method="GET" action="{{ route('vendors.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="q" class="form-label small fw-semibold mb-1">Cari Nama / Kode / WhatsApp</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            class="form-control form-control-sm"
                            placeholder="Ketik kata kunci..."
                            spellcheck="false"
                            enterkeyhint="search"
                        >
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="type-filter" class="form-label small fw-semibold mb-1">Jenis Mitra</label>
                        <select id="type-filter" name="type" class="form-select form-select-sm">
                            <option value="">Semua Jenis</option>
                            <option value="{{ \App\Models\Vendor::TYPE_VENDOR }}" @selected($type === \App\Models\Vendor::TYPE_VENDOR)>Vendor (Pemasok PO)</option>
                            <option value="{{ \App\Models\Vendor::TYPE_PENITIP }}" @selected($type === \App\Models\Vendor::TYPE_PENITIP)>Penitip (Konsinyasi)</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="status-filter" class="form-label small fw-semibold mb-1">Status</label>
                        <select id="status-filter" name="status" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="active" @selected($status === 'active')>Aktif</option>
                            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-uam-primary btn-sm">
                            <i class="bi bi-search me-1" aria-hidden="true"></i>Filter
                        </button>
                        @if ($search !== '' || $type !== '' || $status !== '')
                            <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </search>

            @if ($canManage)
                <div>
                    <a href="{{ route('vendors.create') }}" class="btn btn-uam-cta">
                        <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>Tambah Mitra
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Nama Mitra</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vendors as $vendor)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $vendor->code ?? '—' }}</td>
                            <td>
                                <a href="{{ route('vendors.show', $vendor) }}" class="fw-semibold text-decoration-none text-dark">
                                    {{ $vendor->name }}
                                </a>
                                @if ($vendor->address)
                                    <div class="small text-secondary text-truncate" style="max-width: 280px;">{{ $vendor->address }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($vendor->type === \App\Models\Vendor::TYPE_VENDOR)
                                    <span class="badge badge-uam-sage">Vendor</span>
                                @else
                                    <span class="badge badge-uam-yellow">Penitip</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $vendor->whatsapp ?? '—' }}</td>
                            <td>
                                @if ($vendor->is_active)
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
                                    <a href="{{ route('vendors.show', $vendor) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i>Detail
                                    </a>
                                    @if ($canManage)
                                        <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah
                                        </a>
                                        <form method="POST" action="{{ route('vendors.toggle-status', $vendor) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $vendor->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $vendor->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">
                                Belum ada data vendor atau penitip.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vendors->hasPages())
            <div class="mt-3">
                {{ $vendors->links() }}
            </div>
        @endif
    </div>
@endsection

