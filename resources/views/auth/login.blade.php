<x-layouts.app title="Masuk">
    <div class="container-page max-w-md py-12">
        <h1 class="text-2xl font-bold tracking-tight">Masuk</h1>
        <p class="mt-1 text-sm text-ink-soft">Masuk diperlukan untuk pengelola apotek. Pengunjung dapat melihat katalog tanpa akun.</p>

        <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-4" novalidate data-busy-text="Memproses…">
            @csrf
            <div>
                <label for="email" class="field-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')<p id="email-error" class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="field-label">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="input"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')<p id="password-error" class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" class="size-4">
                Ingat saya di perangkat ini
            </label>
            <button type="submit" class="btn btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-6 text-sm text-ink-soft">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand-700 underline underline-offset-2">Daftar</a></p>
    </div>
</x-layouts.app>
