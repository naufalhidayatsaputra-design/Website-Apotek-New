<x-layouts.admin title="Kategori">
    <h1 class="text-2xl font-bold tracking-tight">Kategori</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-6 max-w-2xl space-y-4 rounded-lg border border-line bg-white p-4" novalidate data-busy-text="Menyimpan…">
        @csrf
        <h2 class="text-base font-semibold">Tambah kategori</h2>
        <div>
            <label for="name" class="field-label">Nama kategori</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" class="input"
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')<p id="name-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="description" class="field-label">Deskripsi (opsional)</label>
            <textarea id="description" name="description" rows="2" maxlength="1000" class="input"
                      @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description') }}</textarea>
            @error('description')<p id="description-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary">Simpan kategori</button>
    </form>

    @if ($categories->isEmpty())
        <p class="mt-8 text-sm text-ink-soft">Belum ada kategori.</p>
    @else
        <div class="mt-8 overflow-x-auto rounded-lg border border-line bg-white">
            <table class="w-full min-w-[32rem] text-left text-sm">
                <caption class="sr-only">Daftar kategori</caption>
                <thead class="border-b border-line bg-surface text-xs uppercase tracking-wide text-ink-soft">
                    <tr>
                        <th scope="col" class="px-4 py-3">Kategori</th>
                        <th scope="col" class="px-4 py-3">Jumlah obat</th>
                        <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ $category->name }}</p>
                                @if ($category->description)<p class="text-xs text-ink-soft">{{ $category->description }}</p>@endif
                            </td>
                            <td class="px-4 py-3">{{ $category->medicines_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-4">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm font-semibold text-brand-700 underline underline-offset-2">Ubah<span class="sr-only"> {{ $category->name }}</span></a>
                                    @if ($category->medicines_count === 0)
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Hapus kategori &quot;{{ $category->name }}&quot;?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-link-danger">Hapus<span class="sr-only"> {{ $category->name }}</span></button>
                                        </form>
                                    @else
                                        <span class="text-xs text-ink-soft">Dipakai obat</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $categories->links() }}</div>
    @endif
</x-layouts.admin>
