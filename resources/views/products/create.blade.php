@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang Baru')
@section('page-subtitle', 'Stok awal selalu dimulai dari 0 dan bertambah melalui GRN, Pembelian Langsung, atau Penerimaan Titipan')

@section('content')
    @php
        $selectedOwnership = old('ownership_type', $defaultOwnership);
    @endphp

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="uam-card p-4">
                <form method="POST" action="{{ route('products.store') }}" data-product-ownership-form data-prevent-double-submit>
                    @csrf

                    <fieldset class="mb-3">
                        <legend class="form-label fw-semibold fs-6 mb-2">
                            Jenis Kepemilikan Barang <span class="text-danger" aria-hidden="true">*</span>
                        </legend>
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <div class="form-check border rounded p-3 ps-5 h-100">
                                    <input
                                        id="ownership_kopma"
                                        name="ownership_type"
                                        type="radio"
                                        value="{{ \App\Models\Product::OWNERSHIP_KOPMA }}"
                                        class="form-check-input"
                                        @checked($selectedOwnership === \App\Models\Product::OWNERSHIP_KOPMA)
                                        required
                                    >
                                    <label for="ownership_kopma" class="form-check-label d-block">
                                        <span class="fw-semibold d-block">Milik Kopma</span>
                                        <span class="small text-secondary">Dinilai dengan HPP rata-rata bergerak dan mendukung notifikasi stok minimum.</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-check border rounded p-3 ps-5 h-100">
                                    <input
                                        id="ownership_titipan"
                                        name="ownership_type"
                                        type="radio"
                                        value="{{ \App\Models\Product::OWNERSHIP_TITIPAN }}"
                                        class="form-check-input"
                                        @checked($selectedOwnership === \App\Models\Product::OWNERSHIP_TITIPAN)
                                        required
                                    >
                                    <label for="ownership_titipan" class="form-check-label d-block">
                                        <span class="fw-semibold d-block">Barang Titipan (Konsinyasi)</span>
                                        <span class="small text-secondary">Stok terpisah tanpa HPP, memiliki penitip &amp; harga setor (harga jual &ge; harga setor).</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @error('ownership_type')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </fieldset>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <label for="code" class="form-label fw-semibold">Kode Barang <span class="text-secondary fw-normal">(opsional)</span></label>
                            <input
                                id="code"
                                name="code"
                                type="text"
                                value="{{ old('code') }}"
                                class="form-control @error('code') is-invalid @enderror"
                                placeholder="Otomatis (KPM-001)"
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
                                Nama Barang <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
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

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="category_id" class="form-label fw-semibold">Kategori</label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">— Pilih Kategori —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="unit" class="form-label fw-semibold">
                                Satuan <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="unit"
                                name="unit"
                                type="text"
                                value="{{ old('unit', 'pcs') }}"
                                class="form-control @error('unit') is-invalid @enderror"
                                placeholder="pcs, botol, pack, bungkus"
                                required
                                @error('unit') aria-invalid="true" aria-describedby="unit-error" @enderror
                            >
                            @error('unit')
                                <div id="unit-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Bagian Khusus Kopma --}}
                    <div data-kopma-fields @class(['row g-3 mb-3', 'd-none' => $selectedOwnership === \App\Models\Product::OWNERSHIP_TITIPAN])>
                        <div class="col-12 col-md-6">
                            <label for="purchase_price" class="form-label fw-semibold">Estimasi Harga Beli (Rp)</label>
                            <input
                                id="purchase_price"
                                name="purchase_price"
                                type="number"
                                step="0.01"
                                min="0"
                                value="{{ old('purchase_price', 0) }}"
                                class="form-control @error('purchase_price') is-invalid @enderror"
                                inputmode="decimal"
                            >
                            <div class="form-text">HPP rata-rata bergerak akan terhitung otomatis saat GRN / Pembelian Langsung.</div>
                            @error('purchase_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="min_stock" class="form-label fw-semibold">Stok Minimum (Notifikasi Kritis)</label>
                            <input
                                id="min_stock"
                                name="min_stock"
                                type="number"
                                min="0"
                                step="1"
                                value="{{ old('min_stock', 5) }}"
                                class="form-control @error('min_stock') is-invalid @enderror"
                                inputmode="numeric"
                            >
                            @error('min_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Bagian Khusus Titipan --}}
                    <div data-titipan-fields @class(['row g-3 mb-3', 'd-none' => $selectedOwnership !== \App\Models\Product::OWNERSHIP_TITIPAN])>
                        <div class="col-12 col-md-6">
                            <label for="consignor_id" class="form-label fw-semibold">
                                Penitip <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <select
                                id="consignor_id"
                                name="consignor_id"
                                class="form-select @error('consignor_id') is-invalid @enderror"
                                @if ($selectedOwnership === \App\Models\Product::OWNERSHIP_TITIPAN) required @endif
                            >
                                <option value="">— Pilih Penitip Aktif —</option>
                                @foreach ($consignors as $consignor)
                                    <option value="{{ $consignor->id }}" @selected((string) old('consignor_id') === (string) $consignor->id)>
                                        {{ $consignor->name }} ({{ $consignor->code }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($consignors->isEmpty())
                                <div class="form-text text-danger">
                                    Belum ada Penitip aktif. Tambahkan dulu di <a href="{{ route('vendors.create', ['type' => 'penitip']) }}">Master Vendor &amp; Penitip</a>.
                                </div>
                            @endif
                            @error('consignor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="consignment_price" class="form-label fw-semibold">
                                Harga Setor ke Penitip (Rp) <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="consignment_price"
                                name="consignment_price"
                                type="number"
                                step="0.01"
                                min="0"
                                value="{{ old('consignment_price', 0) }}"
                                class="form-control @error('consignment_price') is-invalid @enderror"
                                inputmode="decimal"
                            >
                            @error('consignment_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="selling_price" class="form-label fw-semibold">
                                Harga Jual Kopma (Rp) <span class="text-danger" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="selling_price"
                                name="selling_price"
                                type="number"
                                step="0.01"
                                min="0"
                                value="{{ old('selling_price', 0) }}"
                                class="form-control @error('selling_price') is-invalid @enderror"
                                inputmode="decimal"
                                required
                                @error('selling_price') aria-invalid="true" aria-describedby="selling-price-error" @enderror
                            >
                            @error('selling_price')
                                <div id="selling-price-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div data-titipan-margin-box @class(['col-12 col-md-6 d-flex align-items-end', 'd-none' => $selectedOwnership !== \App\Models\Product::OWNERSHIP_TITIPAN])>
                            <div class="alert alert-light border w-100 mb-0 py-2 px-3 small">
                                <div class="text-secondary">Estimasi Margin Tetap Kopma / unit</div>
                                <div class="fw-bold fs-6" data-titipan-margin-value>Rp0</div>
                            </div>
                        </div>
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
                        <label for="is_active" class="form-check-label">Aktifkan barang ini</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-uam-cta">
                            <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
