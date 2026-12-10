@extends('layouts.app')

@section('title', 'Detail Mitra')
@section('page-title', $vendor->name)
@section('page-subtitle', 'Detail '.$vendor->typeLabel().' — '.$vendor->code)

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="uam-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">Informasi Mitra</h2>
                    <div class="d-flex gap-2">
                        <span class="badge {{ $vendor->type === \App\Models\Vendor::TYPE_VENDOR ? 'badge-uam-sage' : 'badge-uam-yellow' }}">
                            {{ $vendor->typeLabel() }}
                        </span>
                        <span class="badge {{ $vendor->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $vendor->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-sm-4 text-secondary">Kode</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $vendor->code ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Nama</dt>
                    <dd class="col-sm-8">{{ $vendor->name }}</dd>

                    <dt class="col-sm-4 text-secondary">WhatsApp</dt>
                    <dd class="col-sm-8">{{ $vendor->whatsapp ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Alamat</dt>
                    <dd class="col-sm-8">{{ $vendor->address ?? '—' }}</dd>

                    <dt class="col-sm-4 text-secondary">Catatan</dt>
                    <dd class="col-sm-8 mb-0">{{ $vendor->notes ?? '—' }}</dd>
                </dl>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
                    </a>
                    @if (auth()->user()?->isAdminKasir())
                        <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-uam-primary btn-sm">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah Data
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="uam-card p-4">
                <h2 class="h6 fw-bold mb-3">Ringkasan Keterkaitan</h2>
                <ul class="list-group list-group-flush small">
                    @if ($vendor->type === \App\Models\Vendor::TYPE_VENDOR)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Purchase Order (PO)</span>
                            <span class="fw-semibold">{{ $vendor->purchase_orders_count }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Penerimaan GRN</span>
                            <span class="fw-semibold">{{ $vendor->grns_count }}</span>
                        </li>
                    @else
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Produk Titipan Terdaftar</span>
                            <span class="fw-semibold">{{ $vendor->products_count }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Dokumen Penerimaan Titipan</span>
                            <span class="fw-semibold">{{ $vendor->consignment_receipts_count }}</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>Rekap Setoran Penitip</span>
                            <span class="fw-semibold">{{ $vendor->consignment_settlements_count }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
@endsection

