<x-layouts.admin title="Add Product">
    <div class="space-y-6">
        <div>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Products</a>
            <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Add New Fruit Product</h2>
        </div>

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            @include('admin.products._form', ['product' => null])

            <div class="flex justify-end gap-3">
                <x-button :href="route('admin.products.index')" variant="ghost">Cancel</x-button>
                <x-button type="submit" size="lg">Create Product</x-button>
            </div>
        </form>
    </div>
</x-layouts.admin>
