<x-layouts.admin title="Edit Category">
    <div class="max-w-2xl space-y-6">
        <div>
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Categories</a>
            <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Edit: {{ $category->name }}</h2>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <x-form.input label="Category Name" name="name" :value="$category->name" required />
                <x-form.input label="Slug" name="slug" :value="$category->slug" />
                <x-form.textarea label="Description" name="description" rows="3" :value="$category->description" />

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.input label="Sort Order" name="sort_order" type="number" min="0" :value="$category->sort_order" />
                    <div class="space-y-1.5">
                        <label for="image" class="block text-sm font-medium text-ink">Replace Image</label>
                        <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm text-ink-muted file:mr-3 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        <x-form.error name="image" />
                    </div>
                </div>

                @if ($category->imageUrl())
                    <div>
                        <p class="mb-2 text-xs font-medium text-ink-muted">Current Image</p>
                        <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="h-24 w-24 rounded-2xl object-cover border border-line">
                    </div>
                @endif

                <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                    <span>Active and visible in storefront</span>
                </label>

                <div class="flex justify-end gap-3 pt-2">
                    <x-button :href="route('admin.categories.index')" variant="ghost">Cancel</x-button>
                    <x-button type="submit">Save Changes</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.admin>
