<x-layouts.admin title="Products">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-semibold text-ink">Fruit Inventory</h2>
                <p class="text-sm text-ink-muted">Manage catalog listings, pricing, stock quantities, and product photography.</p>
            </div>
            <x-button :href="route('admin.products.create')">+ Add Product</x-button>
        </div>

        @if ($lowStockCount > 0 || $outOfStockCount > 0)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-canvas-subtle/80 px-5 py-3.5 text-sm text-ink">
                <div class="flex items-center gap-2.5">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-[#B8832E]"></span>
                    <span class="font-semibold">Inventory Notice:</span>
                    <span class="text-ink-muted">
                        {{ $lowStockCount }} low-stock item(s) and {{ $outOfStockCount }} out-of-stock item(s) need attention.
                    </span>
                </div>
                <div class="flex items-center gap-2.5 text-xs font-semibold">
                    <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="text-ink underline decoration-line underline-offset-4 transition hover:decoration-obsidian">View Low Stock</a>
                    <span class="text-ink-muted/50">&middot;</span>
                    <a href="{{ route('admin.products.index', ['stock' => 'out']) }}" class="text-ink underline decoration-line underline-offset-4 transition hover:decoration-obsidian">View Out of Stock</a>
                </div>
            </div>
        @endif

        {{-- Filters --}}
        <x-card padding="p-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by product name or SKU..."
                        class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none"
                    >
                </div>
                <div class="sm:col-span-3">
                    <select name="category_id" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="stock" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Stock</option>
                        <option value="low" @selected(request('stock') === 'low')>Low Stock</option>
                        <option value="out" @selected(request('stock') === 'out')>Out of Stock</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <x-button type="submit" size="sm" class="w-full">Filter</x-button>
                    @if (request()->hasAny(['search', 'category_id', 'stock']))
                        <x-button :href="route('admin.products.index')" variant="outline" size="sm">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        {{-- Table --}}
        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-brand-50/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Product</th>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Price</th>
                            <th class="px-6 py-3.5">Stock</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($products as $product)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover border border-line/60">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <p class="font-semibold text-ink">{{ $product->name }}</p>
                                                @if ($product->is_featured)
                                                    <x-badge variant="lime">Featured</x-badge>
                                                @endif
                                            </div>
                                            <p class="text-xs text-ink-muted font-mono">{{ $product->sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-ink-muted">{{ $product->category?->name ?? '—' }}</td>
                                <td class="px-6 py-4 font-semibold text-ink tabular-nums">
                                    {{ \App\Support\Currency::formatIdr($product->price) }}
                                    <span class="text-xs font-normal text-ink-muted">/ {{ $product->unit->label() }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($product->stock <= 0)
                                        <x-badge variant="danger">Out of Stock</x-badge>
                                    @elseif ($product->isLowStock())
                                        <x-badge variant="warning">{{ $product->stock }} left</x-badge>
                                    @else
                                        <span class="font-medium tabular-nums text-ink">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$product->is_active ? 'success' : 'neutral'">
                                        {{ $product->is_active ? 'Active' : 'Draft' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <x-button :href="route('admin.products.edit', $product)" variant="outline" size="sm">Edit</x-button>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" size="sm" class="text-danger hover:bg-red-50 hover:text-danger">Delete</x-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-ink-muted">No products match your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <div>{{ $products->links() }}</div>
    </div>
</x-layouts.admin>
