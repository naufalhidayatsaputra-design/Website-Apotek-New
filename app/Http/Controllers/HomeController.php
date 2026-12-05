<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['medicines' => fn ($query) => $query->notExpired()])
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $category) => $category->medicines_count > 0)
            ->values();

        $latest = Medicine::query()
            ->with('category')
            ->notExpired()
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('home', [
            'categories' => $categories,
            'latest' => $latest,
            'totalProducts' => Medicine::query()->notExpired()->count(),
        ]);
    }

    public function about(): View
    {
        return view('about');
    }
}
