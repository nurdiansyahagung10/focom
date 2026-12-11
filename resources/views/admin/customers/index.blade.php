<x-layouts.admin title="Customer Management">
    <div class="space-y-6">
        <div>
            <h2 class="font-display text-2xl font-semibold text-ink">Customers</h2>
            <p class="text-sm text-ink-muted">Monitor registered shoppers, purchase history, and account access.</p>
        </div>

        <x-card padding="p-4">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-7">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or phone..." class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <select name="status" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Accounts</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Deactivated</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <x-button type="submit" size="sm" class="w-full">Filter</x-button>
                    @if (request()->hasAny(['search', 'status']))
                        <x-button :href="route('admin.customers.index')" variant="outline" size="sm">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-brand-50/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Phone</th>
                            <th class="px-6 py-3.5">Orders</th>
                            <th class="px-6 py-3.5">Total Spent</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-ink">{{ $customer->name }}</p>
                                    <p class="text-xs text-ink-muted">{{ $customer->email }}</p>
                                </td>
                                <td class="px-6 py-4 text-ink-muted">{{ $customer->phone ?? '—' }}</td>
                                <td class="px-6 py-4 font-medium tabular-nums">{{ $customer->orders_count }}</td>
                                <td class="px-6 py-4 font-semibold text-ink tabular-nums">
                                    {{ \App\Support\Currency::formatIdr((int) ($customer->total_spent ?? 0)) }}
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$customer->is_active ? 'success' : 'danger'">
                                        {{ $customer->is_active ? 'Active' : 'Deactivated' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <x-button :href="route('admin.customers.show', $customer)" variant="outline" size="sm">View</x-button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-ink-muted">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <div>{{ $customers->links() }}</div>
    </div>
</x-layouts.admin>
