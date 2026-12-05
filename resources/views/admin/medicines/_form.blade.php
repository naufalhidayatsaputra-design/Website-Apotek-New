@php
    $editing = isset($medicine);
    $currentImage = $editing ? $medicine->image_url : null;
@endphp

<form action="{{ $editing ? route('admin.medicines.update', $medicine) : route('admin.medicines.store') }}"
      method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-5" novalidate data-busy-text="Menyimpan…">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="field-label">Nama obat</label>
        <input id="name" name="name" type="text" value="{{ old('name', $medicine->name ?? '') }}" required maxlength="255" class="input"
               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name')<p id="name-error" class="field-error" role="alert">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="category_id" class="field-label">Kategori</label>
        <select id="category_id" name="category_id" required class="input"
                @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $medicine->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @if ($categories->isEmpty())
            <p class="field-hint">Belum ada kategori. <a class="underline" href="{{ route('admin.categories.index') }}">Buat kategori terlebih dahulu</a>.</p>
        @endif
        @error('category_id')<p id="category_id-error" class="field-error" role="alert">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="price" class="field-label">Harga (Rp)</label>
            <input id="price" name="price" type="number" inputmode="numeric" min="0" step="1" value="{{ old('price', $medicine->price ?? '') }}" required class="input"
                   @error('price') aria-invalid="true" aria-describedby="price-error" @enderror>
            @error('price')<p id="price-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="expired" class="field-label">Tanggal kedaluwarsa</label>
            <input id="expired" name="expired" type="date" value="{{ old('expired', isset($medicine) ? $medicine->expired?->format('Y-m-d') : '') }}" required class="input"
                   @if (! $editing) min="{{ today()->format('Y-m-d') }}" @endif
                   @error('expired') aria-invalid="true" aria-describedby="expired-error" @enderror>
            @error('expired')<p id="expired-error" class="field-error" role="alert">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="description" class="field-label">Deskripsi</label>
        <textarea id="description" name="description" rows="5" required maxlength="5000" class="input"
                  aria-describedby="description-hint @error('description') description-error @enderror" @error('description') aria-invalid="true" @enderror>{{ old('description', $medicine->description ?? '') }}</textarea>
        <p id="description-hint" class="field-hint">Isi hanya informasi yang sudah dipastikan benar oleh apotek.</p>
        @error('description')<p id="description-error" class="field-error" role="alert">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="image" class="field-label">Gambar produk (opsional)</label>
        <div class="mb-3">
            <img id="image-preview" src="{{ $currentImage }}" alt="Pratinjau gambar produk" class="size-32 rounded-md border border-line object-cover" @if (! $currentImage) hidden @endif>
        </div>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-preview="image-preview" class="block w-full text-sm file:mr-3 file:min-h-11 file:rounded-md file:border file:border-line file:bg-white file:px-4 file:text-sm file:font-semibold"
               aria-describedby="image-hint @error('image') image-error @enderror" @error('image') aria-invalid="true" @enderror>
        <p id="image-hint" class="field-hint">Format JPG, PNG, atau WebP, maksimal 2 MB.@if ($editing) Kosongkan untuk mempertahankan gambar saat ini.@endif</p>
        @error('image')<p id="image-error" class="field-error" role="alert">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-wrap gap-2 pt-2">
        <button type="submit" class="btn btn-primary">Simpan obat</button>
        <a href="{{ route('admin.medicines.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
