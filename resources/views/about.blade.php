<x-layouts.app title="Tentang" description="Tentang katalog informasi produk apotek.">
    @php $apotek = config('apotek'); @endphp
    <div class="container-page max-w-3xl py-12">
        <h1 class="text-3xl font-bold tracking-tight">Tentang situs ini</h1>
        <p class="mt-4 text-ink-soft">
            Situs ini adalah katalog informasi produk {{ $apotek['name'] }}. Pengunjung dapat menelusuri produk, melihat harga, kategori, dan tanggal kedaluwarsa yang dicatat oleh pengelola apotek.
        </p>

        <h2 class="mt-8 text-xl font-semibold">Yang perlu diketahui</h2>
        <ul class="mt-3 list-disc space-y-2 pl-5 text-ink-soft">
            <li>Situs ini tidak menyediakan pemesanan, pembayaran, atau pengiriman.</li>
            <li>Situs ini tidak menyatakan ketersediaan stok. Hubungi apotek untuk memastikan produk yang Anda cari.</li>
            <li>Situs ini tidak memberikan diagnosis, rekomendasi obat berdasarkan gejala, maupun saran dosis. Tanyakan kepada apoteker atau tenaga kesehatan.</li>
            <li>Produk yang tanggal kedaluwarsanya sudah lewat tidak ditampilkan di katalog.</li>
        </ul>

        @if ($apotek['address'] || $apotek['phone'] || $apotek['whatsapp'] || $apotek['email'] || $apotek['hours'] || $apotek['license_number'])
            <h2 class="mt-8 text-xl font-semibold">Informasi apotek</h2>
            <dl class="mt-3 grid gap-x-6 gap-y-2 text-sm sm:grid-cols-[10rem_1fr]">
                @if ($apotek['address'])<dt class="font-medium">Alamat</dt><dd class="text-ink-soft">{{ $apotek['address'] }}</dd>@endif
                @if ($apotek['hours'])<dt class="font-medium">Jam operasional</dt><dd class="text-ink-soft">{{ $apotek['hours'] }}</dd>@endif
                @if ($apotek['phone'])<dt class="font-medium">Telepon</dt><dd class="text-ink-soft">{{ $apotek['phone'] }}</dd>@endif
                @if ($apotek['whatsapp'])<dt class="font-medium">WhatsApp</dt><dd class="text-ink-soft">{{ $apotek['whatsapp'] }}</dd>@endif
                @if ($apotek['email'])<dt class="font-medium">Email</dt><dd class="text-ink-soft">{{ $apotek['email'] }}</dd>@endif
                @if ($apotek['license_number'])<dt class="font-medium">Nomor izin</dt><dd class="text-ink-soft">{{ $apotek['license_number'] }}</dd>@endif
            </dl>
        @endif
    </div>
</x-layouts.app>
