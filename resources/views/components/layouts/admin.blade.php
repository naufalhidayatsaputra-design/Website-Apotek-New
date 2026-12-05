@props(['title' => null])
@php
    $apotek = config('apotek');
    $items = [
        ['label' => 'Ringkasan', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Obat', 'route' => 'admin.medicines.index', 'active' => request()->routeIs('admin.medicines.*')],
        ['label' => 'Kategori', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? $title.' — Kelola' : 'Kelola' }} — {{ $apotek['name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:shadow">Lewati ke konten</a>

    <header class="border-b border-line bg-white">
        <div class="container-page flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-3">
            <div class="flex items-center gap-2 font-bold text-brand-700">
                <x-icon-pill class="size-6" />
                <span>{{ $apotek['name'] }}</span>
                <span class="badge badge-neutral">Kelola</span>
            </div>

            <nav aria-label="Navigasi pengelolaan" class="flex flex-wrap items-center gap-1">
                @foreach ($items as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-secondary">Lihat situs</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main id="konten" class="container-page py-8">
        <x-flash />
        {{ $slot }}
    </main>

    <dialog id="confirm-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-lg p-0 shadow-xl backdrop:bg-black/40" aria-labelledby="confirm-title">
        <div class="p-6">
            <h2 id="confirm-title" class="text-lg font-semibold">Konfirmasi</h2>
            <p data-confirm-message class="mt-2 text-sm text-ink-soft"></p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-confirm-cancel class="btn btn-secondary">Batal</button>
                <button type="button" data-confirm-accept class="btn btn-danger">Ya, hapus</button>
            </div>
        </div>
    </dialog>
</body>
</html>
