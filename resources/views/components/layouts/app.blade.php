@props(['title' => null, 'description' => null])
@php
    $apotek = config('apotek');
    $pageTitle = $title ? $title.' — '.$apotek['name'] : $apotek['name'];
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Katalog obat', 'route' => 'catalog.index', 'active' => request()->routeIs('catalog.*')],
        ['label' => 'Tentang', 'route' => 'about', 'active' => request()->routeIs('about')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:shadow">Lewati ke konten</a>

    <header class="border-b border-line bg-white">
        <div class="container-page flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-base font-bold text-brand-700">
                <x-icon-pill class="size-6" />
                <span>{{ $apotek['name'] }}</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 md:flex">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kelola apotek</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>

            <button type="button" class="btn btn-secondary md:hidden" data-menu-toggle aria-controls="menu-mobile" aria-expanded="false">
                Menu
            </button>
        </div>

        <div id="menu-mobile" class="hidden border-t border-line md:hidden">
            <nav aria-label="Navigasi seluler" class="container-page flex flex-col gap-1 py-3">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
                <div class="mt-2 flex flex-wrap gap-2 border-t border-line pt-3">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kelola apotek</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-secondary">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main id="konten" class="flex-1">
        @if (session('sukses') || session('gagal'))
            <div class="container-page pt-6"><x-flash /></div>
        @endif
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-line bg-surface">
        <div class="container-page grid gap-8 py-10 md:grid-cols-3">
            <div>
                <p class="flex items-center gap-2 font-bold text-brand-700"><x-icon-pill class="size-5" />{{ $apotek['name'] }}</p>
                <p class="mt-2 text-sm text-ink-soft">Katalog informasi produk apotek.</p>
            </div>

            <nav aria-label="Tautan footer">
                <p class="text-sm font-semibold">Halaman</p>
                <ul class="mt-2 space-y-1 text-sm text-ink-soft">
                    <li><a class="hover:text-ink hover:underline" href="{{ route('home') }}">Beranda</a></li>
                    <li><a class="hover:text-ink hover:underline" href="{{ route('catalog.index') }}">Katalog obat</a></li>
                    <li><a class="hover:text-ink hover:underline" href="{{ route('about') }}">Tentang</a></li>
                </ul>
            </nav>

            @if ($apotek['address'] || $apotek['phone'] || $apotek['whatsapp'] || $apotek['email'] || $apotek['hours'])
                <div>
                    <p class="text-sm font-semibold">Hubungi apotek</p>
                    <ul class="mt-2 space-y-1 text-sm text-ink-soft">
                        @if ($apotek['address'])<li>{{ $apotek['address'] }}</li>@endif
                        @if ($apotek['hours'])<li>Jam operasional: {{ $apotek['hours'] }}</li>@endif
                        @if ($apotek['phone'])<li>Telepon: <a class="underline" href="tel:{{ preg_replace('/[^0-9+]/', '', $apotek['phone']) }}">{{ $apotek['phone'] }}</a></li>@endif
                        @if ($apotek['whatsapp'])<li>WhatsApp: {{ $apotek['whatsapp'] }}</li>@endif
                        @if ($apotek['email'])<li>Email: <a class="underline" href="mailto:{{ $apotek['email'] }}">{{ $apotek['email'] }}</a></li>@endif
                        @if ($apotek['license_number'])<li>Nomor izin: {{ $apotek['license_number'] }}</li>@endif
                    </ul>
                </div>
            @endif
        </div>
        <div class="border-t border-line">
            <p class="container-page py-4 text-xs text-ink-soft">
                Situs ini hanya menampilkan informasi produk dan tidak menyatakan ketersediaan stok. Untuk pertanyaan penggunaan obat, tanyakan kepada apoteker atau tenaga kesehatan.
                &copy; {{ date('Y') }} {{ $apotek['name'] }}.
            </p>
        </div>
    </footer>
</body>
</html>
