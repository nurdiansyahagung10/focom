<x-layouts.admin title="Edit Product">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Products</a>
                <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Edit: {{ $product->name }}</h2>
            </div>
            <x-button :href="route('products.show', $product)" variant="outline" size="sm" target="_blank">View in Storefront</x-button>
        </div>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('admin.products._form', ['product' => $product])

            <div class="flex justify-end gap-3">
                <x-button :href="route('admin.products.index')" variant="ghost">Cancel</x-button>
                <x-button type="submit" size="lg">Save Product Changes</x-button>
            </div>
        </form>

        @if ($product->images->isNotEmpty())
            <x-card class="space-y-4">
                <h3 class="text-base font-semibold text-ink">Existing Gallery Images</h3>
                <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4">
                    @foreach ($product->images as $image)
                        <div class="overflow-hidden rounded-2xl border border-line bg-canvas p-2.5 space-y-2">
                            <div class="relative aspect-square overflow-hidden rounded-xl">
                                <img src="{{ $image->imageUrl() }}" alt="{{ $image->alt_text ?? $product->name }}" class="h-full w-full object-cover">
                                @if ($image->is_primary)
                                    <span class="absolute top-2 left-2 rounded-full bg-brand-600 px-2.5 py-0.5 text-[10px] font-semibold text-white">Primary</span>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Remove this image?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-xl py-1.5 text-xs font-medium text-danger hover:bg-red-50 cursor-pointer">
                                    Remove Image
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </x-card>
        @endif
    </div>
</x-layouts.admin>
