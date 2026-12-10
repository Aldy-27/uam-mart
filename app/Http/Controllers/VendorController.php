<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use App\Services\DocumentNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $vendors = Vendor::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.Str::lower($search).'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(code, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(whatsapp, \'\')) LIKE ?', [$like]);
                });
            })
            ->when(in_array($type, [Vendor::TYPE_VENDOR, Vendor::TYPE_PENITIP], true), function ($query) use ($type): void {
                $query->where('type', $type);
            })
            ->when($status === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->orderByDesc('is_active')
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $summary = [
            'vendor_active' => Vendor::query()->onlyVendors()->active()->count(),
            'penitip_active' => Vendor::query()->onlyConsignors()->active()->count(),
        ];

        return view('vendors.index', [
            'vendors' => $vendors,
            'search' => $search,
            'type' => $type,
            'status' => $status,
            'summary' => $summary,
        ]);
    }

    public function create(Request $request): View
    {
        $defaultType = in_array($request->query('type'), [Vendor::TYPE_VENDOR, Vendor::TYPE_PENITIP], true)
            ? (string) $request->query('type')
            : Vendor::TYPE_VENDOR;

        return view('vendors.create', [
            'defaultType' => $defaultType,
        ]);
    }

    public function store(StoreVendorRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $code = trim((string) ($validated['code'] ?? ''));

        if ($code === '') {
            $prefix = $validated['type'] === Vendor::TYPE_PENITIP ? 'PNT' : 'VND';
            $code = $this->documentNumberService->generateMasterCode($prefix, 'vendors', 'code');
        } else {
            $code = Str::upper($code);
        }

        Vendor::query()->create([
            'code' => $code,
            'type' => $validated['type'],
            'name' => trim($validated['name']),
            'whatsapp' => filled($validated['whatsapp'] ?? null) ? trim((string) $validated['whatsapp']) : null,
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Data vendor/penitip berhasil ditambahkan.');
    }

    public function show(Vendor $vendor): View
    {
        $vendor->loadCount([
            'products',
            'purchaseOrders',
            'grns',
            'consignmentReceipts',
            'consignmentSettlements',
        ]);

        return view('vendors.show', [
            'vendor' => $vendor,
        ]);
    }

    public function edit(Vendor $vendor): View
    {
        return view('vendors.edit', [
            'vendor' => $vendor,
            'hasUsageHistory' => $vendor->hasUsageHistory(),
        ]);
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $validated = $request->validated();

        if ($vendor->type !== $validated['type'] && $vendor->hasUsageHistory()) {
            return back()
                ->withInput()
                ->with('error', 'Jenis mitra tidak dapat diubah karena sudah digunakan pada produk atau transaksi.');
        }

        $code = trim((string) ($validated['code'] ?? ''));

        $vendor->update([
            'code' => $code !== '' ? Str::upper($code) : $vendor->code,
            'type' => $validated['type'],
            'name' => trim($validated['name']),
            'whatsapp' => filled($validated['whatsapp'] ?? null) ? trim((string) $validated['whatsapp']) : null,
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('vendors.index')
            ->with('success', "Data {$vendor->name} berhasil diperbarui.");
    }

    public function toggleStatus(Vendor $vendor): RedirectResponse
    {
        $nextStatus = ! $vendor->is_active;
        $vendor->update(['is_active' => $nextStatus]);

        $statusText = $nextStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('vendors.index')
            ->with('success', "{$vendor->typeLabel()} {$vendor->name} berhasil {$statusText}.");
    }
}

