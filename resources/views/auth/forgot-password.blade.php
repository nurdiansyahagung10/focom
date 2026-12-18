<x-layouts.guest title="Lupa Kata Sandi">
    <div class="space-y-2">
        <a href="{{ route('login') }}" class="text-xs font-semibold text-ink-muted transition hover:text-ink">&larr; Kembali ke halaman Masuk</a>
        <h2 class="pt-1 font-display text-3xl font-semibold tracking-tight text-ink">Lupa kata sandi?</h2>
        <p class="text-sm leading-relaxed text-ink-muted">
            Masukkan alamat email yang terdaftar di akun FreshMart Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-6">
            <x-alert type="success" :message="session('status')" />
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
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

        <x-button type="submit" variant="dark" size="lg" class="w-full">
            Kirim Tautan Reset
        </x-button>
    </form>
</x-layouts.guest>
