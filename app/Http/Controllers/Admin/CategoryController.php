<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->withCount('medicines')->orderBy('name')->paginate(20),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->medicines()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('gagal', 'Kategori masih dipakai oleh obat dan tidak bisa dihapus. Pindahkan obatnya ke kategori lain terlebih dahulu.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('sukses', 'Kategori berhasil dihapus.');
    }
}
