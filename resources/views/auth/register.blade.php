<x-layouts.guest title="Create Account">
    <div class="space-y-2">
        <h2 class="font-display text-3xl font-semibold text-ink">Create your account</h2>
        <p class="text-sm text-ink-muted">Join FreshMart for curated seasonal fruits delivered fresh to your door.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-4">
        @csrf

        <x-form.input
            label="Full Name"
            name="name"
            required
            autofocus
            autocomplete="name"
            placeholder="Siti Rahma"
        />

        <x-form.input
            label="Email Address"
            name="email"
            type="email"
            required
            autocomplete="email"
            placeholder="you@example.com"
        />

        <x-form.input
            label="Phone Number"
            name="phone"
            type="tel"
            autocomplete="tel"
            placeholder="081234567890"
            hint="Used for delivery coordination."
        />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form.input
                label="Password"
                name="password"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Min. 8 characters"
            />

            <x-form.input
                label="Confirm Password"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Repeat password"
            />
        </div>

        <x-button type="submit" variant="dark" size="lg" class="w-full mt-2">
            Create Account
        </x-button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-muted">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-800">
            Sign in
        </a>
    </p>
</x-layouts.guest>
