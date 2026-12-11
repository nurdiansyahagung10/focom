<x-layouts.admin title="Categories">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-semibold text-ink">Fruit Categories</h2>
                <p class="text-sm text-ink-muted">Organize FreshMart's catalog into clean customer-friendly aisles.</p>
            </div>
            <x-button :href="route('admin.categories.create')">+ Add Category</x-button>
        </div>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-brand-50/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Slug</th>
                            <th class="px-6 py-3.5">Products</th>
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($category->imageUrl())
                                            <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="h-10 w-10 rounded-xl object-cover">
                                        @else
                                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 font-semibold">
                                                {{ strtoupper(substr($category->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-ink">{{ $category->name }}</p>
                                            @if ($category->description)
                                                <p class="max-w-xs truncate text-xs text-ink-muted">{{ $category->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-ink-muted font-mono">{{ $category->slug }}</td>
                                <td class="px-6 py-4 font-medium tabular-nums">{{ $category->products_count }}</td>
                                <td class="px-6 py-4 tabular-nums">{{ $category->sort_order }}</td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$category->is_active ? 'success' : 'neutral'">
                                        {{ $category->is_active ? 'Active' : 'Hidden' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <x-button :href="route('admin.categories.edit', $category)" variant="outline" size="sm">Edit</x-button>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="ghost" size="sm" class="text-danger hover:bg-red-50 hover:text-danger">Delete</x-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-ink-muted">No categories created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <div>{{ $categories->links() }}</div>
    </div>
</x-layouts.admin>
