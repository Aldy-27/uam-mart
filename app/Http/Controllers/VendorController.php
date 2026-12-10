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
        $status = (string) $request->query('status', '');
        $perPage = $this->resolvePerPage($request);

        $vendors = Vendor::query()
            ->onlyVendors()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.Str::lower($search).'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(code, \'\')) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(COALESCE(whatsapp, \'\')) LIKE ?', [$like]);
                });
            })
            ->when($status === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'active' => Vendor::query()->onlyVendors()->active()->count(),
            'inactive' => Vendor::query()->onlyVendors()->where('is_active', false)->count(),
        ];

        return view('vendors.index', [
            'vendors' => $vendors,
            'search' => $search,
            'status' => $status,
            'perPage' => $perPage,
            'summary' => $summary,
        ]);
    }

    public function create(): View
    {
        return view('vendors.create');
    }

    public function store(StoreVendorRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $code = trim((string) ($validated['code'] ?? ''));

        if ($code === '') {
            $code = $this->documentNumberService->generateMasterCode('VND', 'vendors', 'code');
        } else {
            $code = Str::upper($code);
        }

        Vendor::query()->create([
            'code' => $code,
            'type' => Vendor::TYPE_VENDOR,
            'name' => trim($validated['name']),
            'whatsapp' => filled($validated['whatsapp'] ?? null) ? trim((string) $validated['whatsapp']) : null,
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Data vendor berhasil ditambahkan.');
    }

    public function show(Vendor $vendor): View
    {
        $this->ensureIsVendor($vendor);

        $vendor->loadCount([
            'purchaseOrders',
            'grns',
            'vendorReturns',
        ]);

        return view('vendors.show', [
            'vendor' => $vendor,
        ]);
    }

    public function edit(Vendor $vendor): View
    {
        $this->ensureIsVendor($vendor);

        return view('vendors.edit', [
            'vendor' => $vendor,
        ]);
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $this->ensureIsVendor($vendor);

        $validated = $request->validated();
        $code = trim((string) ($validated['code'] ?? ''));

        $vendor->update([
            'code' => $code !== '' ? Str::upper($code) : $vendor->code,
            'name' => trim($validated['name']),
            'whatsapp' => filled($validated['whatsapp'] ?? null) ? trim((string) $validated['whatsapp']) : null,
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('vendors.index')
            ->with('success', "Data vendor {$vendor->name} berhasil diperbarui.");
    }

    public function toggleStatus(Vendor $vendor): RedirectResponse
    {
        $this->ensureIsVendor($vendor);

        $nextStatus = ! $vendor->is_active;
        $vendor->update(['is_active' => $nextStatus]);

        $statusText = $nextStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('vendors.index')
            ->with('success', "Vendor {$vendor->name} berhasil {$statusText}.");
    }

    private function ensureIsVendor(Vendor $vendor): void
    {
        abort_unless($vendor->type === Vendor::TYPE_VENDOR, 404);
    }
}
