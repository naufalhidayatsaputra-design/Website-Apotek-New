<x-layouts.admin title="Obat">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight">Obat</h1>
        <a href="{{ route('admin.medicines.create') }}" class="btn btn-primary">Tambah obat</a>
    </div>

    <form action="{{ route('admin.medicines.index') }}" method="GET" role="search" class="mt-6 grid gap-3 md:grid-cols-[1fr_14rem_12rem_auto]">
        <div>
            <label for="q" class="field-label">Cari nama</label>
            <input id="q" name="q" type="search" value="{{ $term }}" maxlength="100" class="input">
        </div>
        <div>
            <label for="kategori" class="field-label">Kategori</label>
            <select id="kategori" name="kategori" class="input">
                <option value="0">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="field-label">Status</label>
            <select id="status" name="status" class="input">
                <option value="">Semua</option>
                <option value="aktif" @selected($status === 'aktif')>Belum kedaluwarsa</option>
                <option value="kedaluwarsa" @selected($status === 'kedaluwarsa')>Sudah kedaluwarsa</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn btn-primary">Terapkan</button>
            @if ($term !== '' || $categoryId > 0 || $status !== '')
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    @if ($medicines->isEmpty())
        <div class="mt-6 rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="font-medium">{{ ($term !== '' || $categoryId > 0 || $status !== '') ? 'Tidak ada obat yang cocok dengan filter.' : 'Belum ada data obat.' }}</p>
            @if ($term === '' && $categoryId === 0 && $status === '')
                <a href="{{ route('admin.medicines.create') }}" class="btn btn-primary mt-4">Tambah obat pertama</a>
            @endif
        </div>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-line bg-white">
            <table class="w-full min-w-[44rem] text-left text-sm">
                <caption class="sr-only">Daftar obat</caption>
                <thead class="border-b border-line bg-surface text-xs uppercase tracking-wide text-ink-soft">
                    <tr>
                        <th scope="col" class="px-4 py-3">Obat</th>
                        <th scope="col" class="px-4 py-3">Kategori</th>
                        <th scope="col" class="px-4 py-3">Harga</th>
                        <th scope="col" class="px-4 py-3">Kedaluwarsa</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($medicines as $medicine)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="relative size-12 shrink-0 overflow-hidden rounded-md border border-line bg-surface">
                                        @if ($medicine->image_url)
                                            <img src="{{ $medicine->image_url }}" alt="" loading="lazy" data-product-img class="size-full object-cover">
                                        @endif
                                        <div data-img-placeholder class="{{ $medicine->image_url ? 'hidden' : '' }} absolute inset-0 flex items-center justify-center text-ink-soft"><x-icon-pill class="size-5" /></div>
                                    </div>
                                    <span class="font-medium">{{ $medicine->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-ink-soft">{{ $medicine->category?->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $medicine->formatted_price }}</td>
                            <td class="px-4 py-3">
                                {{ $medicine->formatted_expired }}
                                @if ($medicine->isExpired())
                                    <span class="badge badge-danger ml-1">Kedaluwarsa</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-4">
                                    @unless ($medicine->isExpired())
                                        <a href="{{ route('catalog.show', $medicine) }}" class="text-sm font-semibold text-brand-700 underline underline-offset-2">Lihat<span class="sr-only"> {{ $medicine->name }}</span></a>
                                    @endunless
                                    <a href="{{ route('admin.medicines.edit', $medicine) }}" class="text-sm font-semibold text-brand-700 underline underline-offset-2">Ubah<span class="sr-only"> {{ $medicine->name }}</span></a>
                                    <form action="{{ route('admin.medicines.destroy', $medicine) }}" method="POST" data-confirm="Hapus obat &quot;{{ $medicine->name }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-link-danger">Hapus<span class="sr-only"> {{ $medicine->name }}</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $medicines->links() }}</div>
    @endif
</x-layouts.admin>
