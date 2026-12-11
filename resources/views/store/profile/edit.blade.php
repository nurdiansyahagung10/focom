<x-layouts.store title="Profile & Shipping Addresses — FreshMart">
    <section class="mx-auto max-w-5xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-600">Account Settings</p>
            <h1 class="mt-1 font-display text-3xl font-semibold text-ink">Profile &amp; Shipping Information</h1>
            <p class="mt-1 text-sm text-ink-muted">Keep your contact details and delivery addresses ready for faster checkout.</p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Profile Info + Password --}}
            <div class="lg:col-span-5 space-y-6">
                <x-card>
                    <h2 class="text-base font-semibold text-ink">Personal Information</h2>
                    <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <x-form.input label="Full Name" name="name" :value="$user->name" required />
                        <x-form.input label="Email Address" name="email" type="email" :value="$user->email" required />
                        <x-form.input label="Phone Number" name="phone" type="tel" :value="$user->phone" />

                        <x-button type="submit" size="md">Save Changes</x-button>
                    </form>
                </x-card>

                <x-card>
                    <h2 class="text-base font-semibold text-ink">Change Password</h2>
                    <form method="POST" action="{{ route('profile.password.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')

                        <x-form.input label="Current Password" name="current_password" type="password" required />
                        <x-form.input label="New Password" name="password" type="password" required />
                        <x-form.input label="Confirm New Password" name="password_confirmation" type="password" required />

                        <x-button type="submit" variant="outline" size="md">Update Password</x-button>
                    </form>
                </x-card>
            </div>

            {{-- Shipping Address Book --}}
            <div class="lg:col-span-7 space-y-6" x-data="{ showAddForm: {{ $errors->hasAny(['label', 'recipient_name', 'address_line', 'city', 'province', 'postal_code']) ? 'true' : 'false' }} }">
                <x-card>
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-base font-semibold text-ink">Saved Shipping Addresses</h2>
                            <p class="text-xs text-ink-muted">Used during checkout for fast delivery.</p>
                        </div>
                        <x-button type="button" size="sm" @click="showAddForm = !showAddForm">
                            <span x-text="showAddForm ? 'Close Form' : '+ Add Address'">+ Add Address</span>
                        </x-button>
                    </div>

                    {{-- Add Address Form --}}
                    <form
                        x-cloak
                        x-show="showAddForm"
                        x-transition
                        method="POST"
                        action="{{ route('profile.addresses.store') }}"
                        class="mt-6 space-y-4 rounded-2xl border border-brand-200/70 bg-brand-50/40 p-5"
                    >
                        @csrf
                        <h3 class="text-sm font-semibold text-brand-800">New Shipping Address</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-form.input label="Label" name="label" placeholder="Home, Office" required />
                            <x-form.input label="Recipient Name" name="recipient_name" :value="$user->name" required />
                        </div>

                        <x-form.input label="Phone Number" name="phone" :value="$user->phone" required />
                        <x-form.textarea label="Street Address" name="address_line" rows="2" placeholder="Street name, house number, landmark" required />

                        <div class="grid gap-4 sm:grid-cols-3">
                            <x-form.input label="City" name="city" required />
                            <x-form.input label="Province" name="province" required />
                            <x-form.input label="Postal Code" name="postal_code" required />
                        </div>

                        <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                            <input type="checkbox" name="is_default" value="1" class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                            <span>Set as default shipping address</span>
                        </label>

                        <div class="flex justify-end gap-2 pt-1">
                            <x-button type="button" variant="ghost" size="sm" @click="showAddForm = false">Cancel</x-button>
                            <x-button type="submit" size="sm">Save Address</x-button>
                        </div>
                    </form>

                    {{-- Saved Address List --}}
                    <div class="mt-6 space-y-4">
                        @forelse ($addresses as $address)
                            <div class="rounded-2xl border p-4 {{ $address->is_default ? 'border-brand-600/40 bg-brand-50/30' : 'border-line bg-surface' }}">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-semibold text-ink">{{ $address->label }}</span>
                                            @if ($address->is_default)
                                                <x-badge variant="brand">Default</x-badge>
                                            @endif
                                        </div>
                                        <p class="text-sm font-medium text-ink">{{ $address->recipient_name }} &middot; {{ $address->phone }}</p>
                                        <p class="text-sm text-ink-muted">
                                            {{ $address->address_line }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if (! $address->is_default)
                                            <form method="POST" action="{{ route('profile.addresses.default', $address) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-button type="submit" variant="outline" size="sm">Set Default</x-button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('profile.addresses.destroy', $address) }}" onsubmit="return confirm('Remove this shipping address?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" size="sm" class="text-danger hover:bg-red-50 hover:text-danger">
                                                Remove
                                            </x-button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <x-empty-state
                                title="No shipping addresses yet"
                                description="Add your home or office address so checkout takes just a few clicks."
                            >
                                <x-button type="button" size="sm" @click="showAddForm = true">Add First Address</x-button>
                            </x-empty-state>
                        @endforelse
                    </div>
                </x-card>
            </div>
        </div>
    </section>
</x-layouts.store>
