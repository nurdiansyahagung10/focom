<x-layouts.store title="Checkout — FreshMart">
    @php
        $defaultAddressId = old('address_id', $addresses->first()?->id);
        $initialShipping = old('shipping_method', \App\Enums\ShippingMethod::Regular->value);
        $shippingCosts = collect($shippingMethods)->mapWithKeys(fn ($m): array => [$m->value => $m->cost()])->all();
    @endphp

    <section
        class="mx-auto max-w-7xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-6 sm:space-y-8"
        x-data="{
            useSaved: {{ $addresses->isNotEmpty() && ! old('recipient_name') ? 'true' : 'false' }},
            selectedAddress: @js($defaultAddressId ? (string) $defaultAddressId : ''),
            shippingMethod: @js($initialShipping),
            shippingCosts: @js($shippingCosts),
            subtotal: {{ $subtotal }},
            formatIdr(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            },
            get shippingCost() {
                return this.shippingCosts[this.shippingMethod] ?? 0;
            },
            get grandTotal() {
                return this.subtotal + this.shippingCost;
            }
        }"
    >
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center rounded-full bg-lime-soft px-3.5 py-1 text-xs font-semibold text-brand-800">
                    Secure Checkout
                </span>
                <h1 class="font-display text-4xl font-semibold text-ink">Complete Your Order</h1>
            </div>
            <a href="{{ route('cart.index') }}" class="rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-obsidian">
                &larr; Back to Cart
            </a>
        </div>

        @if ($errors->any())
            <x-alert type="error" :message="$errors->first()" />
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-8 lg:grid-cols-12">
            @csrf

            <div class="lg:col-span-8 space-y-6">
                {{-- 1. Customer & Shipping Address --}}
                <x-card class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">1</span>
                            <div>
                                <h2 class="text-base font-semibold text-ink">Shipping Address</h2>
                                <p class="text-xs text-ink-muted">Signed in as {{ $user->name }} ({{ $user->email }})</p>
                            </div>
                        </div>

                        @if ($addresses->isNotEmpty())
                            <button
                                type="button"
                                @click="useSaved = !useSaved; if (!useSaved) { selectedAddress = ''; } else { selectedAddress = @js((string) $addresses->first()->id); }"
                                class="rounded-full bg-brand-50 px-3.5 py-1.5 text-xs font-semibold text-brand-800 hover:bg-brand-600 hover:text-white transition cursor-pointer"
                                x-text="useSaved ? '+ New address' : 'Use saved address'"
                            ></button>
                        @endif
                    </div>

                    @if ($addresses->isNotEmpty())
                        <div x-show="useSaved" class="space-y-3">
                            @foreach ($addresses as $address)
                                <label class="flex items-start gap-3 rounded-2xl border p-4 cursor-pointer transition" :class="selectedAddress === '{{ $address->id }}' ? 'border-obsidian bg-canvas-subtle/60' : 'border-line hover:border-brand-200'">
                                    <input
                                        type="radio"
                                        name="address_id"
                                        value="{{ $address->id }}"
                                        x-model="selectedAddress"
                                        :disabled="!useSaved"
                                        class="mt-1 h-4 w-4 text-obsidian focus:ring-obsidian"
                                    >
                                    <div class="space-y-0.5 text-sm">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-ink">{{ $address->label }}</span>
                                            @if ($address->is_default)
                                                <x-badge variant="lime">Default</x-badge>
                                            @endif
                                        </div>
                                        <p class="font-medium text-ink">{{ $address->recipient_name }} &middot; {{ $address->phone }}</p>
                                        <p class="text-ink-muted">
                                            {{ $address->address_line }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <div x-show="!useSaved" x-cloak class="space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-form.input label="Recipient Name" name="recipient_name" :value="$user->name" />
                            <x-form.input label="Phone Number" name="phone" :value="$user->phone" />
                        </div>
                        <x-form.textarea label="Street Address" name="address_line" rows="2" placeholder="Street name, house number, landmark" />
                        <div class="grid gap-4 sm:grid-cols-3">
                            <x-form.input label="City" name="city" />
                            <x-form.input label="Province" name="province" />
                            <x-form.input label="Postal Code" name="postal_code" />
                        </div>
                        <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" checked class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                            <span>Save this address to my account</span>
                        </label>
                    </div>
                </x-card>

                {{-- 2. Shipping Method --}}
                <x-card class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">2</span>
                        <h2 class="text-base font-semibold text-ink">Shipping Method</h2>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ($shippingMethods as $method)
                            <label class="flex flex-col justify-between gap-2 rounded-2xl border p-4 cursor-pointer transition" :class="shippingMethod === '{{ $method->value }}' ? 'border-obsidian bg-canvas-subtle/60' : 'border-line hover:border-brand-200'">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-semibold text-ink">{{ $method->label() }}</p>
                                        <p class="mt-0.5 text-xs text-ink-muted">{{ $method->eta() }}</p>
                                    </div>
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="{{ $method->value }}"
                                        x-model="shippingMethod"
                                        class="mt-0.5 h-4 w-4 text-obsidian focus:ring-obsidian"
                                    >
                                </div>
                                <p class="text-sm font-bold text-ink tabular-nums">
                                    {{ \App\Support\Currency::formatIdr($method->cost()) }}
                                </p>
                            </label>
                        @endforeach
                    </div>
                </x-card>

                {{-- 3. Payment Method --}}
                <x-card class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">3</span>
                        <h2 class="text-base font-semibold text-ink">Payment Method</h2>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($paymentMethods as $method)
                            <label class="flex items-start gap-3 rounded-2xl border border-line p-4 cursor-pointer hover:border-brand-200 has-[:checked]:border-obsidian has-[:checked]:bg-canvas-subtle/60">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $method->value }}"
                                    @checked(old('payment_method', $paymentMethods[0]->value) === $method->value)
                                    class="mt-1 h-4 w-4 text-obsidian focus:ring-obsidian"
                                >
                                <div>
                                    <p class="text-sm font-semibold text-ink">{{ $method->label() }}</p>
                                    <p class="mt-0.5 text-xs text-ink-muted">{{ $method->description() }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </x-card>

                {{-- 4. Delivery Notes --}}
                <x-card class="space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-canvas-subtle text-xs font-bold text-brand-800">4</span>
                        <h2 class="text-base font-semibold text-ink">Delivery Notes (Optional)</h2>
                    </div>
                    <x-form.textarea name="notes" rows="2" placeholder="e.g. Please select slightly firm mangoes, leave with security if unavailable." />
                </x-card>
            </div>

            {{-- Order Summary Sidebar --}}
            <div class="lg:col-span-4">
                <x-card class="sticky top-24 space-y-5">
                    <h2 class="font-display text-2xl font-semibold text-ink">Order Summary</h2>

                    <ul class="divide-y divide-line text-sm">
                        @foreach ($items as $line)
                            <li class="flex items-center justify-between gap-3 py-3 first:pt-0">
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-ink">{{ $line['product']->name }}</p>
                                    <p class="text-xs text-ink-muted tabular-nums">
                                        {{ $line['quantity'] }} &times; {{ \App\Support\Currency::formatIdr($line['product']->price) }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-semibold text-ink tabular-nums">
                                    {{ \App\Support\Currency::formatIdr($line['line_total']) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="space-y-2.5 border-t border-line pt-4 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-ink-muted">Subtotal</dt>
                            <dd class="font-semibold text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($subtotal) }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-ink-muted">Shipping</dt>
                            <dd class="font-semibold text-ink tabular-nums" x-text="formatIdr(shippingCost)"></dd>
                        </div>
                        <div class="flex items-center justify-between border-t border-line pt-3 text-base">
                            <dt class="font-semibold text-ink">Grand Total</dt>
                            <dd class="font-display text-xl font-bold text-ink tabular-nums" x-text="formatIdr(grandTotal)"></dd>
                        </div>
                    </dl>

                    <x-button type="submit" variant="dark" size="lg" class="w-full">
                        Place Order
                    </x-button>
                </x-card>
            </div>
        </form>
    </section>
</x-layouts.store>
