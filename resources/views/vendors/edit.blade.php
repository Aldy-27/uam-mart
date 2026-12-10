@extends('layouts.app')

@section('title', 'Ubah Mitra')
@section('page-title', 'Ubah Data '.$vendor->typeLabel())
@section('page-subtitle', $vendor->name)

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="uam-card p-4">
                <form method="POST" action="{{ route('vendors.update', $vendor) }}" data-prevent-double-submit>
                    @csrf
                    @method('PUT')

                    <fieldset class="mb-3">
                        <legend class="form-label fw-semibold fs-6 mb-2">
                            Jenis Mitra <span class="text-danger" aria-hidden="true">*</span>
                        </legend>

                        @if ($hasUsageHistory)
                            <input type="hidden" name="type" value="{{ $vendor->type }}">
                            <div class="alert alert-light border small mb-0">
                                Jenis mitra dikunci sebagai <strong>{{ $vendor->typeLabel() }}</strong> karena sudah memiliki produk atau riwayat transaksi.
                            </div>
                        @else
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <div class="form-check border rounded p-3 ps-5 h-100">
                                        <input
                                            id="type_vendor"
                                            name="type"
                                            type="radio"
                                            value="{{ \App\Models\Vendor::TYPE_VENDOR }}"
                                            class="form-check-input"
                                            @checked(old('type', $vendor->type) === \App\Models\Vendor::TYPE_VENDOR)
                                            required
                                        >
                                        <label for="type_vendor" class="form-check-label d-block">
                                            <span class="fw-semibold d-block">Vendor (Pemasok Kopma)</span>
                                            <span class="small text-secondary">Dipakai untuk PO, GRN, dan Retur Vendor.</span>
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
                                            @checked(old('type', $vendor->type) === \App\Models\Vendor::TYPE_PENITIP)
                                            required
                                        >
                                        <label for="type_penitip" class="form-check-label d-block">
                                            <span class="fw-semibold d-block">Penitip (Barang Titipan)</span>
                                            <span class="small text-secondary">Dipakai untuk Penerimaan, Setoran, dan Retur Titipan.</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @error('type')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </fieldset>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label for="code" class="form-label fw-semibold">Kode</label>
                            <input
                                id="code"
                                name="code"
                                type="text"
                                value="{{ old('code', $vendor->code) }}"
                                class="form-control @error('code') is-invalid @enderror"
                                spellcheck="false"
                                enterkeyhint="next"
                                @error('code') aria-invalid="true" aria-describedby="code-error" @enderror
                            >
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
                                value="{{ old('name', $vendor->name) }}"
                                class="form-control @error('name') is-invalid @enderror"
                                autocomplete="organization"
                                enterkeyhint="next"
                                required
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
                            value="{{ old('whatsapp', $vendor->whatsapp) }}"
                            class="form-control @error('whatsapp') is-invalid @enderror"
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
                        >{{ old('address', $vendor->address) }}</textarea>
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
                        >{{ old('notes', $vendor->notes) }}</textarea>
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
                            @checked(old('is_active', $vendor->is_active))
                        >
                        <label for="is_active" class="form-check-label">Status mitra aktif</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-uam-cta">
                            <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

