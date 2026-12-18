<x-layouts.guest title="Masuk">
    <div class="space-y-2">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-ink">Selamat datang kembali</h2>
        <p class="text-sm text-ink-muted">Masuk ke akun FreshMart Anda untuk melacak pesanan dan menikmati buah segar pilihan.</p>
    </div>

    @if (session('status'))
        <div class="mt-6">
            <x-alert type="success" :message="session('status')" />
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf

        <x-form.input
            label="Alamat Email"
            name="email"
            type="email"
            required
            autofocus
            autocomplete="email"
            placeholder="nama@email.com"
        />

        <x-form.input
            label="Kata Sandi"
            name="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="Masukkan kata sandi Anda"
        />

        <div class="flex items-center justify-between gap-4">
            <label class="inline-flex items-center gap-2 text-sm text-ink-muted cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-obsidian focus:ring-obsidian">
                <span>Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-ink-muted underline decoration-line underline-offset-4 transition hover:text-ink hover:decoration-obsidian">
                Lupa kata sandi?
            </a>
        </div>

        <x-button type="submit" variant="dark" size="lg" class="w-full">
            Masuk
        </x-button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-muted">
        Baru di FreshMart?
        <a href="{{ route('register') }}" class="font-semibold text-ink underline decoration-line underline-offset-4 hover:decoration-obsidian">
            Daftar akun baru
        </a>
    </p>
</x-layouts.guest>
