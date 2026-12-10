<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsignorRequest;
use App\Http\Requests\UpdateConsignorRequest;
use App\Models\Vendor;
use App\Services\DocumentNumberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConsignorController extends Controller
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $perPage = $this->resolvePerPage($request);

        $consignors = Vendor::query()
            ->onlyConsignors()
            ->withCount('products')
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
            'active' => Vendor::query()->onlyConsignors()->active()->count(),
            'inactive' => Vendor::query()->onlyConsignors()->where('is_active', false)->count(),
        ];

        return view('consignors.index', [
            'consignors' => $consignors,
            'search' => $search,
            'status' => $status,
            'perPage' => $perPage,
            'summary' => $summary,
        ]);
    }

    public function create(): View
    {
        return view('consignors.create');
    }

    public function store(StoreConsignorRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $code = trim((string) ($validated['code'] ?? ''));

        if ($code === '') {
            $code = $this->documentNumberService->generateMasterCode('PNT', 'vendors', 'code');
        } else {
            $code = Str::upper($code);
        }

        Vendor::query()->create([
            'code' => $code,
            'type' => Vendor::TYPE_PENITIP,
            'name' => trim($validated['name']),
            'whatsapp' => filled($validated['whatsapp'] ?? null) ? trim((string) $validated['whatsapp']) : null,
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('consignors.index')
            ->with('success', 'Data penitip berhasil ditambahkan.');
    }

    public function show(Vendor $consignor): View
    {
        $this->ensureIsConsignor($consignor);

        $consignor->loadCount([
            'products',
            'consignmentReceipts',
            'consignmentReturns',
            'consignmentSettlements',
        ]);

        return view('consignors.show', [
            'consignor' => $consignor,
        ]);
    }

    public function edit(Vendor $consignor): View
    {
        $this->ensureIsConsignor($consignor);

        return view('consignors.edit', [
            'consignor' => $consignor,
        ]);
    }

    public function update(UpdateConsignorRequest $request, Vendor $consignor): RedirectResponse
    {
        $this->ensureIsConsignor($consignor);

        $validated = $request->validated();
        $code = trim((string) ($validated['code'] ?? ''));

        $consignor->update([
            'code' => $code !== '' ? Str::upper($code) : $consignor->code,
            'name' => trim($validated['name']),
            'whatsapp' => filled($validated['whatsapp'] ?? null) ? trim((string) $validated['whatsapp']) : null,
            'address' => filled($validated['address'] ?? null) ? trim((string) $validated['address']) : null,
            'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('consignors.index')
            ->with('success', "Data penitip {$consignor->name} berhasil diperbarui.");
    }

    public function toggleStatus(Vendor $consignor): RedirectResponse
    {
        $this->ensureIsConsignor($consignor);

        $nextStatus = ! $consignor->is_active;
        $consignor->update(['is_active' => $nextStatus]);

        $statusText = $nextStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('consignors.index')
            ->with('success', "Penitip {$consignor->name} berhasil {$statusText}.");
    }

    private function ensureIsConsignor(Vendor $consignor): void
    {
        abort_unless($consignor->type === Vendor::TYPE_PENITIP, 404);
    }
}

