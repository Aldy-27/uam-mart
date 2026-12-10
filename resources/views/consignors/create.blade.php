@extends('layouts.app')

@section('title', 'Tambah Penitip')
@section('page-title', 'Tambah Penitip Baru')
@section('page-subtitle', 'Mitra pemilik barang titipan (konsinyasi) untuk Penerimaan, Setoran, dan Retur Titipan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="uam-card p-4">
                <form method="POST" action="{{ route('consignors.store') }}" data-prevent-double-submit>
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label for="code" class="form-label fw-semibold">Kode Penitip <span class="text-secondary fw-normal">(opsional)</span></label>
                            <input
                                id="code"
                                name="code"
                                type="text"
                                value="{{ old('code') }}"
                                class="form-control @error('code') is-invalid @enderror"
                                placeholder="Otomatis (PNT-001)"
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
                                Nama Penitip <span class="text-danger" aria-hidden="true">*</span>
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
                    </div>

                    <div class="mb-3">
                        <label for="whatsapp" class="form-label fw-semibold">Nomor WhatsApp</label>
                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="tel"
                            value="{{ old('whatsapp') }}"
                            class="form-control @error('whatsapp') is-invalid @enderror"
                            placeholder="Contoh: 085612345678"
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
                        <label for="address" class="form-label fw-semibold">Alamat / Kontak Lokasi</label>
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
                        <label for="notes" class="form-label fw-semibold">Catatan Kesepakatan</label>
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
                        <label for="is_active" class="form-check-label">Aktifkan penitip ini</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('consignors.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-uam-cta">
                            <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan Penitip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

