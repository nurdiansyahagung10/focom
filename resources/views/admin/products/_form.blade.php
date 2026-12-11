@php
    $specs = $product?->specifications ?? [];
@endphp

<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-8 space-y-5">
        <x-card class="space-y-4">
            <h3 class="text-base font-semibold text-ink">Basic Information</h3>

            <x-form.input label="Product Name" name="name" :value="$product?->name" required placeholder="e.g. Harumanis Mango" />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.select label="Category" name="category_id" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </x-form.select>

                <x-form.input label="SKU" name="sku" :value="$product?->sku" required placeholder="FM-TRP-001" />
            </div>

            <x-form.input label="Short Description" name="short_description" :value="$product?->short_description" placeholder="One-line freshness highlight for cards." />
            <x-form.textarea label="Full Description" name="description" rows="4" :value="$product?->description" required />
        </x-card>

        <x-card class="space-y-4">
            <h3 class="text-base font-semibold text-ink">Product Specifications</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="Origin" name="spec_origin" :value="$specs['Origin'] ?? null" placeholder="e.g. Probolinggo, East Java" />
                <x-form.input label="Taste Profile" name="spec_taste" :value="$specs['Taste Profile'] ?? null" placeholder="e.g. Rich honey sweet" />
                <x-form.input label="Storage Guide" name="spec_storage" :value="$specs['Storage'] ?? null" placeholder="e.g. Refrigerate at 4°C–8°C" />
                <x-form.input label="Average Size / Pack" name="spec_size" :value="$specs['Average Size'] ?? ($specs['Pack Size'] ?? null)" placeholder="e.g. 2–3 fruits per kg" />
            </div>
        </x-card>

        <x-card class="space-y-4">
            <h3 class="text-base font-semibold text-ink">Product Images</h3>
            <div class="space-y-1.5">
                <label for="images" class="block text-sm font-medium text-ink">Upload Images (up to 5, max 3MB each)</label>
                <input id="images" name="images[]" type="file" multiple accept="image/*" class="block w-full text-sm text-ink-muted file:mr-3 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                <x-form.error name="images" />
                <x-form.error name="images.*" />
            </div>
        </x-card>
    </div>

    <div class="lg:col-span-4 space-y-5">
        <x-card class="space-y-4">
            <h3 class="text-base font-semibold text-ink">Pricing &amp; Unit</h3>

            <x-form.input label="Price (IDR)" name="price" type="number" min="0" step="500" :value="$product?->price" required placeholder="38000" hint="Integer Rupiah value, e.g. 38000 for Rp 38.000" />

            <x-form.select label="Unit of Measurement" name="unit" required>
                @foreach ($units as $unit)
                    <option value="{{ $unit->value }}" @selected(old('unit', $product?->unit?->value) === $unit->value)>
                        {{ $unit->displayName() }}
                    </option>
                @endforeach
            </x-form.select>

            <x-form.input label="Unit Weight (grams)" name="unit_weight_grams" type="number" min="1" :value="$product?->unit_weight_grams" placeholder="1000" />
        </x-card>

        <x-card class="space-y-4">
            <h3 class="text-base font-semibold text-ink">Inventory &amp; Visibility</h3>

            <x-form.input label="Available Stock" name="stock" type="number" min="0" :value="$product?->stock ?? 20" required />
            <x-form.input label="Low Stock Alert Threshold" name="low_stock_threshold" type="number" min="0" :value="$product?->low_stock_threshold ?? 10" required />

            <div class="space-y-2.5 pt-1">
                <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                    <span>Active in storefront</span>
                </label>

                <label class="flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product?->is_featured ?? false)) class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                    <span>Highlight as featured fruit</span>
                </label>
            </div>
        </x-card>
    </div>
</div>
