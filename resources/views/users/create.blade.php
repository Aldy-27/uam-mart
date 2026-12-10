@extends('layouts.app')

@section('title', 'Tambah User')
@section('page-title', 'Tambah User Baru')
@section('page-subtitle', 'Buat akun Admin/Kasir atau Pemilik untuk akses SIM Kopma')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="uam-card p-4">
                <form method="POST" action="{{ route('users.store') }}" data-prevent-double-submit>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            autocomplete="name"
                            enterkeyhint="next"
                            required
                            autofocus
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                        >
                        @error('name')
                            <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            autocomplete="email"
                            spellcheck="false"
                            enterkeyhint="next"
                            required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        >
                        @error('email')
                            <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <fieldset class="mb-3">
                        <legend class="form-label fw-semibold fs-6 mb-2">
                            Role Pengguna <span class="text-danger" aria-hidden="true">*</span>
                        </legend>
                        <div class="d-flex flex-column gap-2">
                            <div class="form-check border rounded p-3 ps-5">
                                <input
                                    id="role_admin_kasir"
                                    name="role"
                                    type="radio"
                                    value="{{ \App\Models\User::ROLE_ADMIN_KASIR }}"
                                    class="form-check-input"
                                    @checked(old('role', \App\Models\User::ROLE_ADMIN_KASIR) === \App\Models\User::ROLE_ADMIN_KASIR)
                                    required
                                >
                                <label for="role_admin_kasir" class="form-check-label d-block">
                                    <span class="fw-semibold d-block">Admin / Kasir</span>
                                    <span class="small text-secondary">Akses operasional penuh: master data, pembelian, stok, kasir POS, barang titipan, user, dan laporan.</span>
                                </label>
                            </div>
                            <div class="form-check border rounded p-3 ps-5">
                                <input
                                    id="role_pemilik"
                                    name="role"
                                    type="radio"
                                    value="{{ \App\Models\User::ROLE_PEMILIK }}"
                                    class="form-check-input"
                                    @checked(old('role') === \App\Models\User::ROLE_PEMILIK)
                                    required
                                >
                                <label for="role_pemilik" class="form-check-label d-block">
                                    <span class="fw-semibold d-block">Pemilik</span>
                                    <span class="small text-secondary">Akses pantau (hanya baca): dashboard, laporan, notifikasi stok rendah, dan lihat data operasional.</span>
                                </label>
                            </div>
                        </div>
                        @error('role')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </fieldset>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            Password <span class="text-danger" aria-hidden="true">*</span>
                        </label>
                        <div class="input-group">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="new-password"
                                minlength="8"
                                enterkeyhint="done"
                                required
                                aria-describedby="password-help @error('password') password-error @enderror"
                                @error('password') aria-invalid="true" @enderror
                            >
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                data-password-toggle="password"
                                aria-pressed="false"
                                aria-label="Tampilkan password"
                            >
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div id="password-help" class="form-text">Minimal 8 karakter.</div>
                        @error('password')
                            <div id="password-error" class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            id="is_active"
                            name="is_active"
                            type="checkbox"
                            value="1"
                            class="form-check-input"
                            @checked(old('is_active', true))
                        >
                        <label for="is_active" class="form-check-label">Aktifkan akun langsung setelah dibuat</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-uam-cta">
                            <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

