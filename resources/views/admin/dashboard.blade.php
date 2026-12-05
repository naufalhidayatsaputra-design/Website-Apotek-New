<x-layouts.admin title="Ringkasan">
    <h1 class="text-2xl font-bold tracking-tight">Ringkasan</h1>

    <dl class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
        <div class="rounded-lg border border-line bg-white p-4">
            <dt class="text-sm text-ink-soft">Total obat</dt>
            <dd class="mt-1 text-2xl font-bold">{{ $totalMedicines }}</dd>
        </div>
        <div class="rounded-lg border border-line bg-white p-4">
            <dt class="text-sm text-ink-soft">Tampil di katalog</dt>
            <dd class="mt-1 text-2xl font-bold">{{ $activeMedicines }}</dd>
        </div>
        <div class="rounded-lg border border-line bg-white p-4">
            <dt class="text-sm text-ink-soft">Sudah kedaluwarsa</dt>
            <dd class="mt-1 text-2xl font-bold">{{ $expiredMedicines }}</dd>
        </div>
        <div class="rounded-lg border border-line bg-white p-4">
            <dt class="text-sm text-ink-soft">Tanpa gambar</dt>
            <dd class="mt-1 text-2xl font-bold">{{ $withoutImage }}</dd>
        </div>
        <div class="rounded-lg border border-line bg-white p-4">
            <dt class="text-sm text-ink-soft">Kategori</dt>
            <dd class="mt-1 text-2xl font-bold">{{ $totalCategories }}</dd>
        </div>
    </dl>

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.medicines.create') }}" class="btn btn-primary">Tambah obat</a>
        <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary">Kelola obat</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kelola kategori</a>
    </div>

    @if ($totalCategories === 0)
        <div role="note" class="mt-6 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            Belum ada kategori. Setiap obat wajib memiliki kategori, jadi buat kategori terlebih dahulu di menu Kategori.
        </div>
    @endif

    <section class="mt-8" aria-labelledby="judul-terbaru">
        <h2 id="judul-terbaru" class="text-lg font-semibold">Terakhir diperbarui</h2>
        @if ($recent->isEmpty())
            <p class="mt-2 text-sm text-ink-soft">Belum ada data obat.</p>
        @else
            <ul class="mt-3 divide-y divide-line rounded-lg border border-line bg-white">
                @foreach ($recent as $medicine)
                    <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                        <div>
                            <p class="font-medium">{{ $medicine->name }}</p>
                            <p class="text-xs text-ink-soft">{{ $medicine->category?->name }} · Diperbarui {{ $medicine->updated_at?->locale('id')->translatedFormat('j F Y, H:i') }}</p>
                        </div>
                        <a href="{{ route('admin.medicines.edit', $medicine) }}" class="text-sm font-semibold text-brand-700 underline underline-offset-2">Ubah</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.admin>
