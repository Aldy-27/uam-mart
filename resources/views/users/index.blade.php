@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('page-subtitle', 'Kelola akun Admin/Kasir dan Pemilik — akun tidak dihapus agar riwayat transaksi tetap utuh')

@section('content')
    <div class="uam-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <search class="flex-grow-1">
                <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label for="q" class="form-label small fw-semibold mb-1">Cari Nama / Email</label>
                        <input
                            id="q"
                            name="q"
                            type="search"
                            value="{{ $search }}"
                            class="form-control form-control-sm"
                            placeholder="Ketik nama atau email..."
                            spellcheck="false"
                            enterkeyhint="search"
                        >
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="role-filter" class="form-label small fw-semibold mb-1">Role</label>
                        <select id="role-filter" name="role" class="form-select form-select-sm">
                            <option value="">Semua Role</option>
                            <option value="{{ \App\Models\User::ROLE_ADMIN_KASIR }}" @selected($role === \App\Models\User::ROLE_ADMIN_KASIR)>Admin / Kasir</option>
                            <option value="{{ \App\Models\User::ROLE_PEMILIK }}" @selected($role === \App\Models\User::ROLE_PEMILIK)>Pemilik</option>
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
                        @if ($search !== '' || $role !== '' || $status !== '' || ($perPage ?? 10) !== 10)
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                        @endif
                    </div>
                </form>
            </search>

            <div>
                <a href="{{ route('users.create') }}" class="btn btn-uam-cta">
                    <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i>Tambah User
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->name }}</div>
                                @if (auth()->id() === $item->id)
                                    <span class="badge badge-uam-sage small">Akun Anda</span>
                                @endif
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>
                                @if ($item->isAdminKasir())
                                    <span class="badge badge-uam-yellow">Admin / Kasir</span>
                                @else
                                    <span class="badge badge-uam-sage">Pemilik</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->is_active)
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
                                    <a href="{{ route('users.edit', $item) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah
                                    </a>

                                    @php
                                        $isLastActiveAdmin = $item->isAdminKasir() && $item->is_active && $activeAdminCount <= 1;
                                        $isSelfActive = auth()->id() === $item->id && $item->is_active;
                                    @endphp

                                    <form method="POST" action="{{ route('users.toggle-status', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="btn btn-sm {{ $item->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                            @disabled($isLastActiveAdmin || $isSelfActive)
                                            title="{{ $isLastActiveAdmin ? 'Minimal 1 Admin/Kasir harus tetap aktif' : ($isSelfActive ? 'Tidak dapat menonaktifkan akun sendiri' : '') }}"
                                        >
                                            @if ($item->is_active)
                                                <i class="bi bi-person-slash me-1" aria-hidden="true"></i>Nonaktifkan
                                            @else
                                                <i class="bi bi-person-check me-1" aria-hidden="true"></i>Aktifkan
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">
                                Tidak ada data pengguna yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('layouts.partials.pagination', ['paginator' => $users])
    </div>
@endsection

