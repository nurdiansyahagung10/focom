<x-layouts.admin :title="'Customer: '.$customer->name">
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Customers</a>
                <div class="mt-2 flex items-center gap-3">
                    <h2 class="font-display text-2xl font-semibold text-ink">{{ $customer->name }}</h2>
                    <x-badge :variant="$customer->is_active ? 'success' : 'danger'">
                        {{ $customer->is_active ? 'Active' : 'Deactivated' }}
                    </x-badge>
                </div>
                <p class="mt-1 text-xs text-ink-muted">{{ $customer->email }} &middot; Joined {{ $customer->created_at->format('d M Y') }}</p>
            </div>

            <form method="POST" action="{{ route('admin.customers.toggle-status', $customer) }}">
                @csrf
                @method('PATCH')
                <x-button type="submit" :variant="$customer->is_active ? 'outline' : 'primary'" size="sm">
                    {{ $customer->is_active ? 'Deactivate Account' : 'Activate Account' }}
                </x-button>
            </form>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-4 space-y-6">
                <x-card class="space-y-2 text-sm">
                    <h3 class="text-base font-semibold text-ink">Contact Information</h3>
                    <p class="text-ink-muted">Phone: <span class="text-ink">{{ $customer->phone ?? '—' }}</span></p>
                    <p class="text-ink-muted">Total Orders: <span class="font-semibold text-ink">{{ $customer->orders->count() }}</span></p>
                </x-card>

                <x-card class="space-y-3 text-sm">
                    <h3 class="text-base font-semibold text-ink">Saved Addresses</h3>
                    @forelse ($customer->addresses as $address)
                        <div class="rounded-2xl border border-line p-3 text-xs space-y-0.5">
                            <p class="font-semibold text-ink">{{ $address->label }} @if($address->is_default) <span class="text-brand-600">(Default)</span> @endif</p>
                            <p class="text-ink-muted">{{ $address->address_line }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-ink-muted">No saved addresses.</p>
                    @endforelse
                </x-card>
            </div>

            <div class="lg:col-span-8">
                <x-card class="space-y-4">
                    <h3 class="text-base font-semibold text-ink">Order History</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-line text-xs uppercase text-ink-muted">
                                <tr>
                                    <th class="pb-2.5">Order #</th>
                                    <th class="pb-2.5">Date</th>
                                    <th class="pb-2.5">Status</th>
                                    <th class="pb-2.5 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @forelse ($customer->orders as $order)
                                    <tr>
                                        <td class="py-3 font-mono text-xs font-semibold">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="text-brand-700 hover:underline">{{ $order->order_number }}</a>
                                        </td>
                                        <td class="py-3 text-xs text-ink-muted">{{ $order->placed_at->format('d M Y') }}</td>
                                        <td class="py-3"><x-status-badge :status="$order->status" /></td>
                                        <td class="py-3 text-right font-semibold tabular-nums">{{ \App\Support\Currency::formatIdr($order->total) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-ink-muted">No orders placed yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-card>
            </div>
        </div>
    </div>
</x-layouts.admin>
