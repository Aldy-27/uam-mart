<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use App\Services\DocumentNumberService;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly InventoryService $inventoryService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $ownership = (string) $request->query('ownership', '');
        $categoryId = (string) $request->query('category_id', '');
        $status = (string) $request->query('status', '');
        $perPage = $this->resolvePerPage($request);

        $products = Product::query()
            ->with(['category', 'consignor'])
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.Str::lower($search).'%';
                $query->where(function ($nested) use ($like): void {
                    $nested->whereRaw('LOWER(name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(code) LIKE ?', [$like]);
                });
            })
            ->when(in_array($ownership, [Product::OWNERSHIP_KOPMA, Product::OWNERSHIP_TITIPAN], true), function ($query) use ($ownership): void {
                $query->where('ownership_type', $ownership);
            })
            ->when($categoryId !== '' && ctype_digit($categoryId), function ($query) use ($categoryId): void {
                $query->where('category_id', (int) $categoryId);
            })
            ->when($status === 'active', function ($query): void {
                $query->where('is_active', true);
            })
            ->when($status === 'inactive', function ($query): void {
                $query->where('is_active', false);
            })
            ->when($status === 'low_stock', function ($query): void {
                $query->where('ownership_type', Product::OWNERSHIP_KOPMA)
                    ->where('is_active', true)
                    ->whereColumn('stock', '<=', 'min_stock');
            })
            ->orderByDesc('is_active')
            ->orderBy('ownership_type')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        $summary = [
            'kopma_active' => Product::query()->kopma()->active()->count(),
            'titipan_active' => Product::query()->titipan()->active()->count(),
            'low_stock_kopma' => Product::query()
                ->kopma()
                ->active()
                ->whereColumn('stock', '<=', 'min_stock')
                ->count(),
        ];

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'ownership' => $ownership,
            'categoryId' => $categoryId,
            'status' => $status,
            'perPage' => $perPage,
            'summary' => $summary,
        ]);
    }

    public function create(Request $request): View
    {
        $defaultOwnership = in_array($request->query('ownership'), [Product::OWNERSHIP_KOPMA, Product::OWNERSHIP_TITIPAN], true)
            ? (string) $request->query('ownership')
            : Product::OWNERSHIP_KOPMA;

        return view('products.create', [
            'defaultOwnership' => $defaultOwnership,
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'consignors' => Vendor::query()->onlyConsignors()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $isTitipan = $validated['ownership_type'] === Product::OWNERSHIP_TITIPAN;

        $code = trim((string) ($validated['code'] ?? ''));
        if ($code === '') {
            $prefix = $isTitipan ? 'TTP' : 'KPM';
            $code = $this->documentNumberService->generateMasterCode($prefix, 'products', 'code');
        } else {
            $code = Str::upper($code);
        }

        $product = Product::query()->create([
            'code' => $code,
            'name' => trim($validated['name']),
            'category_id' => $validated['category_id'] ?? null,
            'unit' => trim($validated['unit']),
            'ownership_type' => $validated['ownership_type'],
            'consignor_id' => $isTitipan ? (int) $validated['consignor_id'] : null,
            'purchase_price' => $isTitipan ? 0 : round((float) ($validated['purchase_price'] ?? 0), 2),
            'moving_average_cost' => 0,
            'consignment_price' => $isTitipan ? round((float) $validated['consignment_price'], 2) : 0,
            'selling_price' => round((float) $validated['selling_price'], 2),
            'stock' => 0,
            'min_stock' => $isTitipan ? 0 : (int) ($validated['min_stock'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->inventoryService->syncLowStockNotification($product);

        return redirect()
            ->route('products.index')
            ->with('success', "Barang {$product->name} ({$product->code}) berhasil ditambahkan.");
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'consignor']);

        $recentMovements = $product->stockMovements()
            ->with('creator')
            ->latest('movement_date')
            ->latest('id')
            ->limit(15)
            ->get();

        return view('products.show', [
            'product' => $product,
            'recentMovements' => $recentMovements,
        ]);
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'hasHistory' => $product->hasStockOrTransactionHistory(),
            'categories' => Category::query()->orderBy('name')->get(),
            'consignors' => Vendor::query()->onlyConsignors()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        if ($product->ownership_type !== $validated['ownership_type'] && $product->hasStockOrTransactionHistory()) {
            return back()
                ->withInput()
                ->with('error', 'Jenis kepemilikan barang tidak dapat diubah karena sudah memiliki stok atau riwayat mutasi.');
        }

        $isTitipan = $validated['ownership_type'] === Product::OWNERSHIP_TITIPAN;

        $product->update([
            'code' => Str::upper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'category_id' => $validated['category_id'] ?? null,
            'unit' => trim($validated['unit']),
            'ownership_type' => $validated['ownership_type'],
            'consignor_id' => $isTitipan ? (int) $validated['consignor_id'] : null,
            'purchase_price' => $isTitipan ? 0 : round((float) ($validated['purchase_price'] ?? 0), 2),
            'consignment_price' => $isTitipan ? round((float) $validated['consignment_price'], 2) : 0,
            'selling_price' => round((float) $validated['selling_price'], 2),
            'min_stock' => $isTitipan ? 0 : (int) ($validated['min_stock'] ?? 0),
            'is_active' => $request->boolean('is_active', false),
        ]);

        $this->inventoryService->syncLowStockNotification($product->fresh());

        return redirect()
            ->route('products.index')
            ->with('success', "Data barang {$product->name} berhasil diperbarui.");
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $nextStatus = ! $product->is_active;
        $product->update(['is_active' => $nextStatus]);
        $this->inventoryService->syncLowStockNotification($product->fresh());

        $statusText = $nextStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('products.index')
            ->with('success', "Barang {$product->name} berhasil {$statusText}.");
    }
}

