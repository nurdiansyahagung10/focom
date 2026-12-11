<x-layouts.admin title="Create Category">
    <div class="max-w-2xl space-y-6">
        <div>
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Categories</a>
            <h2 class="mt-2 font-display text-2xl font-semibold text-ink">New Fruit Category</h2>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <x-form.input label="Category Name" name="name" required placeholder="e.g. Exotic Fruits" />
                <x-form.input label="Slug" name="slug" placeholder="Leave blank to auto-generate" />
                <x-form.textarea label="Description" name="description" rows="3" placeholder="Short description displayed in catalog." />

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.input label="Sort Order" name="sort_order" type="number" min="0" value="0" />
                    <div class="space-y-1.5">
                        <label for="image" class="block text-sm font-medium text-ink">Category Image</label>
                        <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm text-ink-muted file:mr-3 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        <x-form.error name="image" />
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                    <span>Active and visible in storefront</span>
                </label>

                <div class="flex justify-end gap-3 pt-2">
                    <x-button :href="route('admin.categories.index')" variant="ghost">Cancel</x-button>
                    <x-button type="submit">Create Category</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.admin>
