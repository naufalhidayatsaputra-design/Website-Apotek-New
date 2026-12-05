<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public const SORTS = [
        'terbaru' => 'Terbaru',
        'nama' => 'Nama A–Z',
        'harga_terendah' => 'Harga terendah',
        'harga_tertinggi' => 'Harga tertinggi',
    ];

    public function index(Request $request): View
    {
        $term = Str::limit(trim((string) $request->query('q', '')), 100, '');
        $categoryId = (int) $request->query('kategori', 0);
        $sort = (string) $request->query('urut', 'terbaru');

        if (! array_key_exists($sort, self::SORTS)) {
            $sort = 'terbaru';
        }

        $categories = Category::query()
            ->withCount(['medicines' => fn ($query) => $query->notExpired()])
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $category) => $category->medicines_count > 0)
            ->values();

        $medicines = Medicine::query()
            ->with('category')
            ->notExpired()
            ->search($term)
            ->when($categoryId > 0, fn ($query) => $query->where('medicines.category_id', $categoryId))
            ->sortedBy($sort)
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'medicines' => $medicines,
            'categories' => $categories,
            'term' => $term,
            'categoryId' => $categoryId,
            'sort' => $sort,
            'sorts' => self::SORTS,
        ]);
    }

    public function show(int $medicine): View
    {
        // Produk yang sudah kedaluwarsa tidak ditampilkan sebagai produk publik.
        $medicine = Medicine::query()
            ->with('category')
            ->notExpired()
            ->findOrFail($medicine);

        return view('catalog.show', ['medicine' => $medicine]);
    }
}
