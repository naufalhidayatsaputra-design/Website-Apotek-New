@props(['medicine'])

<article class="flex h-full flex-col overflow-hidden rounded-lg border border-line bg-white">
    <a href="{{ route('catalog.show', $medicine) }}" class="block" tabindex="-1" aria-hidden="true">
        <div class="relative aspect-square bg-surface">
            @if ($medicine->image_url)
                <img src="{{ $medicine->image_url }}" alt="" loading="lazy" data-product-img class="size-full object-cover">
            @endif
            <div data-img-placeholder class="{{ $medicine->image_url ? 'hidden' : '' }} absolute inset-0 flex flex-col items-center justify-center gap-2 text-ink-soft">
                <x-icon-pill class="size-10" />
                <span class="text-xs">Gambar belum tersedia</span>
            </div>
        </div>
    </a>
    <div class="flex flex-1 flex-col p-4">
        @if ($medicine->category)
            <p class="text-xs font-medium text-ink-soft">{{ $medicine->category->name }}</p>
        @endif
        <h3 class="mt-1 text-base font-semibold leading-snug">
            <a href="{{ route('catalog.show', $medicine) }}" class="hover:text-brand-700 hover:underline">{{ $medicine->name }}</a>
        </h3>
        <p class="mt-2 text-lg font-semibold text-brand-700">{{ $medicine->formatted_price }}</p>
        <p class="mt-auto pt-3 text-xs text-ink-soft">Kedaluwarsa: {{ $medicine->formatted_expired }}</p>
    </div>
</article>
