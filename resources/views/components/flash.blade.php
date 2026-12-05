@if (session('sukses'))
    <div role="status" class="mb-6 rounded-md border border-brand-200 bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800">
        {{ session('sukses') }}
    </div>
@endif

@if (session('gagal'))
    <div role="alert" class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
        {{ session('gagal') }}
    </div>
@endif
