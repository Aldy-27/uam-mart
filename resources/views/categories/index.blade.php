@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page-title', 'Kategori Barang')
@section('page-subtitle', 'Kelompokkan barang Kopma dan barang titipan agar mudah dicari dan dilaporkan')

@section('content')
    @php
        $canManage = auth()->user()?->isAdminKasir() ?? false;
    @endphp

    <div class="uam-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <search class="flex-grow-1">
                <form method="GET" action="{{ route('categories.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="q" class="form-label small fw-semibold mb-1">Cari Nama Kategori</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            class="form-control form-control-sm"
                            placeholder="Ketik nama kategori..."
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
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </search>

            @if ($canManage)
                <div>
                    <a href="{{ route('categories.create') }}" class="btn btn-uam-cta">
                        <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>Tambah Kategori
                    </a>
                </div>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Nama Kategori</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col" class="text-center">Jumlah Barang</th>
                        <th scope="col">Status</th>
                        @if ($canManage)
                            <th scope="col" class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="small text-secondary">{{ $category->description ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge badge-uam-sage">{{ $category->products_count }}</span>
                            </td>
                            <td>
                                @if ($category->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            @if ($canManage)
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah
                                        </a>
                                        <form method="POST" action="{{ route('categories.toggle-status', $category) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $category->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $canManage ? 5 : 4 }}" class="text-center text-secondary py-4">
                                Belum ada kategori barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('layouts.partials.pagination', ['paginator' => $categories])
    </div>
@endsection

