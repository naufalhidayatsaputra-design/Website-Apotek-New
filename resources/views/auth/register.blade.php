<x-layouts.app title="Daftar">
    <div class="container-page max-w-md py-12">
        <h1 class="text-2xl font-bold tracking-tight">Buat akun</h1>
        <p class="mt-1 text-sm text-ink-soft">Akun baru berperan sebagai pengunjung. Akses pengelolaan hanya diberikan oleh pengelola apotek.</p>

        <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-4" novalidate data-busy-text="Memproses…">
            @csrf
            <div>
                <label for="name" class="field-label">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="input"
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')<p id="name-error" class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')<p id="email-error" class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="field-label">Kata sandi</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="input"
                       aria-describedby="password-hint @error('password') password-error @enderror" @error('password') aria-invalid="true" @enderror>
                <p id="password-hint" class="field-hint">Minimal 8 karakter.</p>
                @error('password')<p id="password-error" class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="field-label">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
            </div>
            <button type="submit" class="btn btn-primary w-full">Daftar</button>
        </form>

        <p class="mt-6 text-sm text-ink-soft">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand-700 underline underline-offset-2">Masuk</a></p>
    </div>
</x-layouts.app>
