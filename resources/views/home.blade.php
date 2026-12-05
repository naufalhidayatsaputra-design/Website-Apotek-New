<x-layouts.app description="Telusuri katalog informasi produk apotek: nama, kategori, harga, dan tanggal kedaluwarsa.">
    <section class="border-b border-line bg-brand-50">
        <div class="container-page py-12 sm:py-16">
            <h1 class="max-w-2xl text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                Cari informasi produk apotek dengan mudah
            </h1>
            <p class="mt-3 max-w-2xl text-base text-ink-soft">
                Telusuri katalog obat dan produk apotek, lihat harga serta tanggal kedaluwarsa, tanpa perlu membuat akun.
            </p>

            <form action="{{ route('catalog.index') }}" method="GET" role="search" class="mt-6 flex max-w-2xl flex-col gap-2 sm:flex-row">
                <label for="cari-beranda" class="sr-only">Cari nama obat</label>
                <input id="cari-beranda" type="search" name="q" class="input flex-1" placeholder="Ketik nama obat atau produk" maxlength="100">
                <button type="submit" class="btn btn-primary">Cari produk</button>
            </form>

            <p class="mt-4 text-sm text-ink-soft">
                <a href="{{ route('catalog.index') }}" class="font-semibold text-brand-700 underline underline-offset-2">Lihat seluruh katalog</a>
                @if ($totalProducts > 0)
                    ({{ $totalProducts }} produk)
                @endif
            </p>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section class="container-page mt-12" aria-labelledby="judul-kategori">
            <h2 id="judul-kategori" class="text-xl font-semibold">Telusuri berdasarkan kategori</h2>
            <ul class="mt-4 flex flex-wrap gap-2">
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ route('catalog.index', ['kategori' => $category->id]) }}" class="btn btn-secondary">
                            {{ $category->name }}
                            <span class="text-ink-soft">({{ $category->medicines_count }})</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="container-page mt-12" aria-labelledby="judul-terbaru">
        <div class="flex items-end justify-between gap-4">
            <h2 id="judul-terbaru" class="text-xl font-semibold">Produk terbaru di katalog</h2>
            @if ($latest->isNotEmpty())
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-brand-700 underline underline-offset-2">Semua produk</a>
            @endif
        </div>

        @if ($latest->isEmpty())
            <div class="mt-4 rounded-lg border border-dashed border-slate-300 p-8 text-center">
                <p class="font-medium">Katalog belum memiliki produk.</p>
                <p class="mt-1 text-sm text-ink-soft">Produk akan tampil di sini setelah ditambahkan oleh pengelola apotek.</p>
            </div>
        @else
            <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($latest as $medicine)
                    <x-product-card :medicine="$medicine" />
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.app>
