<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicineRequest;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $term = Str::limit(trim((string) $request->query('q', '')), 100, '');
        $categoryId = (int) $request->query('kategori', 0);
        $status = (string) $request->query('status', '');

        $medicines = Medicine::query()
            ->with('category')
            ->search($term)
            ->when($categoryId > 0, fn ($query) => $query->where('medicines.category_id', $categoryId))
            ->when($status === 'aktif', fn ($query) => $query->notExpired())
            ->when($status === 'kedaluwarsa', fn ($query) => $query->expiredOnly())
            ->orderByDesc('medicines.id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.medicines.index', [
            'medicines' => $medicines,
            'categories' => Category::query()->orderBy('name')->get(),
            'term' => $term,
            'categoryId' => $categoryId,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.medicines.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(MedicineRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $storedImage = null;

        if ($request->hasFile('image')) {
            $storedImage = $request->file('image')->store('medicines', 'public');
            $data['medicine_image'] = $storedImage;
        }

        try {
            Medicine::create($data);
        } catch (Throwable $e) {
            if ($storedImage !== null) {
                Storage::disk('public')->delete($storedImage);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.medicines.index')
            ->with('sukses', 'Obat berhasil ditambahkan.');
    }

    public function edit(Medicine $medicine): View
    {
        return view('admin.medicines.edit', [
            'medicine' => $medicine,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(MedicineRequest $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $oldManagedImage = $medicine->hasManagedImage() ? $medicine->medicine_image : null;
        $newImage = null;

        // Tanpa unggahan baru, gambar lama dipertahankan apa adanya.
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('medicines', 'public');
            $data['medicine_image'] = $newImage;
        }

        try {
            $medicine->update($data);
        } catch (Throwable $e) {
            if ($newImage !== null) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($newImage !== null && $oldManagedImage !== null) {
            Storage::disk('public')->delete($oldManagedImage);
        }

        return redirect()
            ->route('admin.medicines.index')
            ->with('sukses', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $managedImage = $medicine->hasManagedImage() ? $medicine->medicine_image : null;

        $medicine->delete();

        // File lama di public/gambars tidak pernah dihapus oleh aplikasi.
        if ($managedImage !== null) {
            Storage::disk('public')->delete($managedImage);
        }

        return redirect()
            ->route('admin.medicines.index')
            ->with('sukses', 'Obat berhasil dihapus.');
    }
}
