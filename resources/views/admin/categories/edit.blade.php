<x-layouts.admin title="Ubah kategori">
    <h1 class="mb-6 text-2xl font-bold tracking-tight">Ubah kategori</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="max-w-2xl space-y-4" novalidate data-busy-text="Menyimpan…">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="field-label">Nama kategori</label>
            <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required maxlength="100" class="input"
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')<p id="name-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="description" class="field-label">Deskripsi (opsional)</label>
            <textarea id="description" name="description" rows="3" maxlength="1000" class="input"
                      @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description', $category->description) }}</textarea>
            @error('description')<p id="description-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</x-layouts.admin>
