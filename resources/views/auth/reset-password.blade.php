<x-layouts.guest title="Atur Ulang Kata Sandi">
    <div class="space-y-2">
        <h2 class="font-display text-3xl font-semibold tracking-tight text-ink">Atur ulang kata sandi</h2>
        <p class="text-sm text-ink-muted">Buat kata sandi baru yang kuat untuk mengamankan akun FreshMart Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-form.input
            label="Alamat Email"
            name="email"
            type="email"
            :value="$email"
            required
            autocomplete="email"
        />

        <x-form.input
            label="Kata Sandi Baru"
            name="password"
            type="password"
            required
            autofocus
            autocomplete="new-password"
            placeholder="Minimal 8 karakter"
        />

        <x-form.input
            label="Konfirmasi Kata Sandi Baru"
            name="password_confirmation"
            type="password"
            required
            autocomplete="new-password"
            placeholder="Ulangi kata sandi baru"
        />

        <x-button type="submit" variant="dark" size="lg" class="w-full">
            Simpan Kata Sandi Baru
        </x-button>
    </form>
</x-layouts.guest>
