<x-layouts.app :title="$medicine->name" :description="'Informasi produk '.$medicine->name.': harga dan tanggal kedaluwarsa.'">
    <div class="container-page py-8">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
            <ol class="flex flex-wrap items-center gap-2">
                <li><a class="hover:underline" href="{{ route('home') }}">Beranda</a></li>
                <li aria-hidden="true">/</li>
                <li><a class="hover:underline" href="{{ route('catalog.index') }}">Katalog obat</a></li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-medium text-ink">{{ $medicine->name }}</li>
            </ol>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-12">
            <div class="relative aspect-square overflow-hidden rounded-lg border border-line bg-surface">
                @if ($medicine->image_url)
                    <img src="{{ $medicine->image_url }}" alt="Gambar produk {{ $medicine->name }}" data-product-img class="size-full object-cover">
                @endif
                <div data-img-placeholder class="{{ $medicine->image_url ? 'hidden' : '' }} absolute inset-0 flex flex-col items-center justify-center gap-2 text-ink-soft">
                    <x-icon-pill class="size-16" />
                    <span class="text-sm">Gambar belum tersedia</span>
                </div>
            </div>

            <div>
                @if ($medicine->category)
                    <a href="{{ route('catalog.index', ['kategori' => $medicine->category_id]) }}" class="badge badge-neutral hover:bg-brand-50">{{ $medicine->category->name }}</a>
                @endif
                <h1 class="mt-3 text-3xl font-bold tracking-tight">{{ $medicine->name }}</h1>
                <p class="mt-3 text-2xl font-semibold text-brand-700">{{ $medicine->formatted_price }}</p>

                <h2 class="mt-8 text-sm font-semibold uppercase tracking-wide text-ink-soft">Deskripsi</h2>
                <p class="mt-2 whitespace-pre-line text-ink">{{ $medicine->description }}</p>

                <dl class="mt-8 divide-y divide-line rounded-lg border border-line text-sm">
                    <div class="flex justify-between gap-4 px-4 py-3">
                        <dt class="text-ink-soft">Tanggal kedaluwarsa</dt>
                        <dd class="font-medium">{{ $medicine->formatted_expired }}</dd>
                    </div>
                    @if ($medicine->category)
                        <div class="flex justify-between gap-4 px-4 py-3">
                            <dt class="text-ink-soft">Kategori</dt>
                            <dd class="font-medium">{{ $medicine->category->name }}</dd>
                        </div>
                    @endif
                </dl>

                <p class="mt-6 rounded-md bg-surface px-4 py-3 text-sm text-ink-soft">
                    Halaman ini tidak menyatakan ketersediaan stok. Hubungi apotek untuk memastikan produk, dan tanyakan kepada apoteker mengenai aturan pakai.
                </p>

                <a href="{{ route('catalog.index') }}" class="btn btn-secondary mt-6">&larr; Kembali ke katalog</a>
            </div>
        </div>
    </div>
</x-layouts.app>
