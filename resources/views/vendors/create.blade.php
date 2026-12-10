@extends('layouts.app')

@section('title', 'Tambah Vendor / Penitip')
@section('page-title', 'Tambah Vendor atau Penitip')
@section('page-subtitle', 'Penitip tidak akan muncul pada pilihan vendor di Purchase Order (PO)')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="uam-card p-4">
                <form method="POST" action="{{ route('vendors.store') }}" data-prevent-double-submit>
                    @csrf

                    <fieldset class="mb-3">
                        <legend class="form-label fw-semibold fs-6 mb-2">
                            Jenis Mitra <span class="text-danger" aria-hidden="true">*</span>
                        </legend>
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <div class="form-check border rounded p-3 ps-5 h-100">
                                    <input
                                        id="type_vendor"
                                        name="type"
                                        type="radio"
                                        value="{{ \App\Models\Vendor::TYPE_VENDOR }}"
                                        class="form-check-input"
                                        @checked(old('type', $defaultType) === \App\Models\Vendor::TYPE_VENDOR)
                                        required
                                    >
                                    <label for="type_vendor" class="form-check-label d-block">
                                        <span class="fw-semibold d-block">Vendor (Pemasok Kopma)</span>
                                        <span class="small text-secondary">Dipakai untuk Purchase Order (PO), GRN, dan Retur Vendor.</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-check border rounded p-3 ps-5 h-100">
                                    <input
                                        id="type_penitip"
                                        name="type"
                                        type="radio"
                                        value="{{ \App\Models\Vendor::TYPE_PENITIP }}"
                                        class="form-check-input"
                                        @checked(old('type', $defaultType) === \App\Models\Vendor::TYPE_PENITIP)
                                        required
                                    >
                                    <label for="type_penitip" class="form-check-label d-block">
                                        <span class="fw-semibold d-block">Penitip (Barang Titipan)</span>
                                        <span class="small text-secondary">Dipakai untuk Penerimaan Titipan, Setoran Penitip, dan Retur Titipan.</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @error('type')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </fieldset>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label for="code" class="form-label fw-semibold">Kode <span class="text-secondary fw-normal">(opsional)</span></label>
                            <input
                                id="code"
                                name="code"
                                type="text"
                                value="{{ old('code') }}"
                                class="form-control @error('code') is-invalid @enderror"
                                placeholder="Otomatis (VND-001)"
                                spellcheck="false"
                                enterkeyhint="next"
                                aria-describedby="code-help @error('code') code-error @enderror"
                                @error('code') aria-invalid="true" @enderror
                            >
                            <div id="code-help" class="form-text">Kosongkan untuk generate otomatis.</div>
                            @error('code')
                                <div id="code-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-8">
                            <label for="name" class="form-label fw-semibold">
                                Nama Vendor / Penitip <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                autocomplete="organization"
                                enterkeyhint="next"
                                required
                                autofocus
                                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                            >
                            @error('name')
                                <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="tel"
                            value="{{ old('whatsapp') }}"
                            class="form-control @error('whatsapp') is-invalid @enderror"
                            placeholder="Contoh: 081234567890"
                            autocomplete="tel"
                            inputmode="tel"
                            spellcheck="false"
                            enterkeyhint="next"
                            @error('whatsapp') aria-invalid="true" aria-describedby="whatsapp-error" @enderror
                        >
                        @error('whatsapp')
                            <div id="whatsapp-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Alamat</label>
                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            class="form-control @error('address') is-invalid @enderror"
                            autocomplete="street-address"
                            @error('address') aria-invalid="true" aria-describedby="address-error" @enderror
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <div id="address-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">Catatan</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            class="form-control @error('notes') is-invalid @enderror"
                            @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div id="notes-error" class="invalid-feedback">{{ $message }}</div>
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
                        <label for="is_active" class="form-check-label">Aktifkan mitra ini</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-uam-cta">
                            <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan Mitra
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

