<x-layouts.guest title="Sign In">
    <div class="space-y-2">
        <h2 class="font-display text-3xl font-semibold text-ink">Welcome back</h2>
        <p class="text-sm text-ink-muted">Sign in to your FreshMart account to manage orders and fresh deliveries.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
        @csrf

        <x-form.input
            label="Email Address"
            name="email"
            type="email"
            required
            autofocus
            autocomplete="email"
            placeholder="you@example.com"
        />

        <x-form.input
            label="Password"
            name="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="Enter your password"
        />

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-ink-muted cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                <span>Remember me</span>
            </label>
        </div>

        <x-button type="submit" variant="dark" size="lg" class="w-full">
            Sign In
        </x-button>
    </form>

    <p class="mt-6 text-center text-sm text-ink-muted">
        New to FreshMart?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-800">
            Create an account
        </a>
    </p>
</x-layouts.guest>
