@extends('layouts.app')

@section('title', 'Detail Penitip')
@section('page-title', $consignor->name)
@section('page-subtitle', 'Detail Penitip — '.($consignor->code ?? 'Tanpa Kode'))

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="uam-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Informasi Penitip</h2>
                    <div class="d-flex gap-2">
                        <span class="badge badge-uam-yellow">Penitip</span>
                        <span class="badge {{ $consignor->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $consignor->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4 text-secondary">Kode</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $consignor->code ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Nama Penitip</dt>
                    <dd class="col-sm-8">{{ $consignor->name }}</dd>

                    <dt class="col-sm-4 text-secondary">WhatsApp</dt>
                    <dd class="col-sm-8">{{ $consignor->whatsapp ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Alamat / Lokasi</dt>
                    <dd class="col-sm-8">{{ $consignor->address ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Catatan</dt>
                    <dd class="col-sm-8 mb-0">{{ $consignor->notes ?? '—' }}</dd>
                </dl>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('consignors.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
                    </a>
                    @if (auth()->user()?->isAdminKasir())
                        <a href="{{ route('consignors.edit', $consignor) }}" class="btn btn-uam-primary btn-sm">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah Data
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="uam-card p-4">
                <h2 class="h6 fw-bold mb-3">Ringkasan Konsinyasi</h2>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Produk Titipan Terdaftar</span>
                        <span class="fw-semibold">{{ $consignor->products_count }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Penerimaan Titipan</span>
                        <span class="fw-semibold">{{ $consignor->consignment_receipts_count }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Retur Titipan</span>
                        <span class="fw-semibold">{{ $consignor->consignment_returns_count }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span>Rekap Setoran Penitip</span>
                        <span class="fw-semibold">{{ $consignor->consignment_settlements_count }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection

