<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalMedicines' => Medicine::query()->count(),
            'activeMedicines' => Medicine::query()->notExpired()->count(),
            'expiredMedicines' => Medicine::query()->expiredOnly()->count(),
            'withoutImage' => Medicine::query()->whereNull('medicine_image')->count(),
            'totalCategories' => Category::query()->count(),
            'recent' => Medicine::query()->with('category')->latest('updated_at')->limit(5)->get(),
        ]);
    }
}
