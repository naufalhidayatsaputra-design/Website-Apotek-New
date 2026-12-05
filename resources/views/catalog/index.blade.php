<x-layouts.app title="Katalog obat" description="Telusuri katalog produk apotek berdasarkan nama dan kategori.">
    <div class="container-page py-10">
        <h1 class="text-3xl font-bold tracking-tight">Katalog obat</h1>

        <form action="{{ route('catalog.index') }}" method="GET" role="search" class="mt-6 grid gap-3 md:grid-cols-[1fr_14rem_12rem_auto]">
            <div>
                <label for="q" class="field-label">Cari nama produk</label>
                <input id="q" type="search" name="q" value="{{ $term }}" class="input" maxlength="100" placeholder="Contoh: nama obat">
            </div>
            <div>
                <label for="kategori" class="field-label">Kategori</label>
                <select id="kategori" name="kategori" class="input">
                    <option value="0">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }} ({{ $category->medicines_count }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="urut" class="field-label">Urutkan</label>
                <select id="urut" name="urut" class="input">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                @if ($term !== '' || $categoryId > 0 || $sort !== 'terbaru')
                    <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <p class="mt-6 text-sm text-ink-soft" aria-live="polite">
            @if ($medicines->total() > 0)
                Menampilkan {{ $medicines->firstItem() }}–{{ $medicines->lastItem() }} dari {{ $medicines->total() }} produk
            @else
                0 produk ditemukan
            @endif
        </p>

        @if ($medicines->isEmpty())
            <div class="mt-4 rounded-lg border border-dashed border-slate-300 p-10 text-center">
                @if ($term !== '' || $categoryId > 0)
                    <p class="font-medium">Tidak ada produk yang cocok dengan pencarian Anda.</p>
                    <p class="mt-1 text-sm text-ink-soft">Coba kata kunci lain atau hapus filter kategori.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-secondary mt-4">Tampilkan semua produk</a>
                @else
                    <p class="font-medium">Katalog belum memiliki produk.</p>
                    <p class="mt-1 text-sm text-ink-soft">Produk akan tampil di sini setelah ditambahkan oleh pengelola apotek.</p>
                @endif
            </div>
        @else
            <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($medicines as $medicine)
                    <x-product-card :medicine="$medicine" />
                @endforeach
            </div>

            <div class="mt-8">{{ $medicines->links() }}</div>
        @endif
    </div>
</x-layouts.app>
