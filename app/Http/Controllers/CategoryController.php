<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $perPage = $this->resolvePerPage($request);

        $categories = Category::query()
            ->withCount('products')
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.Str::lower($search).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$like]);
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

        return view('categories.index', [
            'categories' => $categories,
            'search' => $search,
            'status' => $status,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Category::query()->create([
            'name' => trim($validated['name']),
            'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();

        $category->update([
            'name' => trim($validated['name']),
            'description' => filled($validated['description'] ?? null) ? trim((string) $validated['description']) : null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function toggleStatus(Category $category): RedirectResponse
    {
        $nextStatus = ! $category->is_active;
        $category->update(['is_active' => $nextStatus]);

        $statusText = $nextStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()
            ->route('categories.index')
            ->with('success', "Kategori {$category->name} berhasil {$statusText}.");
    }
}

