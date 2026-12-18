<x-layouts.admin title="Manual Sentiment Annotation">
    <div class="space-y-6" x-data="{ importOpen: {{ $errors->hasAny(['csv_file', 'default_product_id']) ? 'true' : 'false' }} }">
        {{-- Header --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('admin.sentiment.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to AI Sentiment Dashboard</a>
                <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Ground-Truth Sentiment Annotation</h2>
                <p class="mt-1 max-w-2xl text-sm text-ink-muted">
                    Label each review strictly based on its immutable <code class="font-mono text-xs text-brand-700">original_review_text</code>, independent of star ratings, to build a leak-free Multinomial Naive Bayes training dataset.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-button type="button" variant="secondary" size="sm" @click="importOpen = !importOpen">
                    + Import CSV Dataset
                </x-button>
                <x-button :href="route('admin.sentiment.export-labeled')" variant="dark" size="sm">
                    Export Labeled CSV ({{ $stats['annotated'] }})
                </x-button>
                <x-button :href="route('admin.sentiment.export')" variant="outline" size="sm">
                    Export All Raw CSV
                </x-button>
            </div>
        </div>

        {{-- Collapsible CSV Import Panel --}}
        <x-card x-cloak x-show="importOpen" x-transition padding="p-5" class="space-y-4 border-brand-200 bg-brand-50/30">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-ink">Import Reviews from CSV (Research Dataset)</h3>
                    <p class="mt-0.5 text-xs text-ink-muted">
                        Required column: <code class="font-mono text-brand-700">review_text</code> (or <code class="font-mono">ulasan</code>). Optional columns: <code class="font-mono">product_slug</code>, <code class="font-mono">rating</code> (1–5), <code class="font-mono">sentiment_label</code> (<code class="font-mono">positive</code>/<code class="font-mono">negative</code>).
                    </p>
                </div>
                <a href="{{ route('admin.sentiment.import-template') }}" class="rounded-full bg-surface px-3.5 py-1.5 text-xs font-semibold text-brand-700 border border-line hover:border-brand-600">
                    Download Sample CSV
                </a>
            </div>

            <form method="POST" action="{{ route('admin.sentiment.import') }}" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-12 items-end">
                @csrf
                <div class="sm:col-span-5 space-y-1.5">
                    <label for="csv_file" class="block text-xs font-semibold text-ink">CSV File (max 5MB)</label>
                    <input id="csv_file" name="csv_file" type="file" accept=".csv,.txt" required class="block w-full text-xs text-ink-muted file:mr-3 file:rounded-full file:border-0 file:bg-brand-600 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-brand-800">
                    <x-form.error name="csv_file" />
                </div>

                <div class="sm:col-span-4">
                    <x-form.select label="Default Product (if CSV omits slug)" name="default_product_id">
                        <option value="">Auto (First Active Product)</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('default_product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>

                <div class="sm:col-span-3 flex flex-col gap-2">
                    <label class="inline-flex items-center gap-2 text-xs text-ink cursor-pointer">
                        <input type="checkbox" name="make_visible" value="1" class="h-4 w-4 rounded border-line text-brand-600 focus:ring-brand-600">
                        <span>Show on storefront</span>
                    </label>
                    <x-button type="submit" size="sm" class="w-full">Upload &amp; Import</x-button>
                </div>
            </form>
        </x-card>

        {{-- Progress Bar & KPI Summary --}}
        <x-card padding="p-5" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-ink-muted">Your Annotation Progress</p>
                    <p class="mt-0.5 text-sm font-semibold text-ink tabular-nums">
                        {{ $stats['annotated'] }} of {{ $stats['total'] }} reviews labeled ({{ $stats['progress_pct'] }}%)
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <x-badge variant="warning">{{ $stats['remaining'] }} Remaining</x-badge>
                    <x-badge variant="success">{{ $stats['positive'] }} Positive</x-badge>
                    <x-badge variant="danger">{{ $stats['negative'] }} Negative</x-badge>
                </div>
            </div>

            <div class="h-2.5 w-full overflow-hidden rounded-full bg-canvas-subtle">
                <div class="h-full rounded-full bg-obsidian transition-all duration-300" style="width: {{ $stats['progress_pct'] }}%"></div>
            </div>
        </x-card>

        {{-- Queue Tabs + Filter Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex items-center gap-1 rounded-full border border-line bg-canvas-subtle/80 p-1 text-xs font-semibold">
                <a href="{{ route('admin.sentiment.annotations.index', ['status' => 'unannotated']) }}" class="rounded-full px-4 py-2 transition {{ $currentStatus === 'unannotated' ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}">
                    Unannotated Queue ({{ $stats['remaining'] }})
                </a>
                <a href="{{ route('admin.sentiment.annotations.index', ['status' => 'annotated']) }}" class="rounded-full px-4 py-2 transition {{ $currentStatus === 'annotated' ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}">
                    Annotated ({{ $stats['annotated'] }})
                </a>
                <a href="{{ route('admin.sentiment.annotations.index', ['status' => 'all']) }}" class="rounded-full px-4 py-2 transition {{ $currentStatus === 'all' ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}">
                    All ({{ $stats['total'] }})
                </a>
            </div>

            <form method="GET" action="{{ route('admin.sentiment.annotations.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="status" value="{{ $currentStatus }}">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search review text..."
                    class="rounded-full border border-line bg-surface px-4 py-2 text-xs text-ink focus:border-brand-600 focus:outline-none"
                >
                <select name="product_id" class="rounded-full border border-line bg-surface px-3.5 py-2 text-xs text-ink focus:border-brand-600 focus:outline-none">
                    <option value="">All Products</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>
                <x-button type="submit" size="sm">Filter</x-button>
                @if (request()->hasAny(['search', 'product_id']))
                    <x-button :href="route('admin.sentiment.annotations.index', ['status' => $currentStatus])" variant="outline" size="sm">Reset</x-button>
                @endif
            </form>
        </div>

        {{-- Annotation Queue Cards --}}
        <div class="space-y-4">
            @forelse ($reviews as $review)
                @php
                    $myAnnotation = $review->annotations->firstWhere('annotator_id', auth()->id());
                    $otherAnnotations = $review->annotations->where('annotator_id', '!=', auth()->id());
                @endphp

                <x-card padding="p-5" class="space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-semibold text-ink-muted">#{{ $review->id }}</span>
                                <span class="text-sm font-semibold text-ink">{{ $review->product?->name ?? 'Deleted Product' }}</span>
                                <x-badge variant="neutral">Rating: {{ $review->rating }}&#9733;</x-badge>
                                @if ($review->source === 'csv_import')
                                    <x-badge variant="lime">CSV Import</x-badge>
                                @endif
                                @if ($myAnnotation)
                                    <x-badge :variant="$myAnnotation->sentiment_label->badgeVariant()">
                                        Your Label: {{ $myAnnotation->sentiment_label->label() }}
                                    </x-badge>
                                @endif
                            </div>
                            <p class="text-xs text-ink-muted">
                                By {{ $review->user?->name ?? 'Customer' }} &middot; Order {{ $review->order?->order_number }} &middot; {{ $review->created_at->format('d M Y') }}
                            </p>
                        </div>

                        @if ($otherAnnotations->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach ($otherAnnotations as $other)
                                    <x-badge variant="brand">
                                        {{ $other->annotator?->name ?? 'Annotator' }}: {{ $other->sentiment_label->label() }}
                                    </x-badge>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Immutable Original Review Text --}}
                    <div class="rounded-2xl border border-brand-200/70 bg-brand-50/40 p-4">
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-brand-700 mb-1.5">Immutable Original Review Text</p>
                        <p class="text-sm leading-relaxed text-ink">{{ $review->original_review_text }}</p>
                    </div>

                    {{-- Quick Labeling Form --}}
                    <form method="POST" action="{{ route('admin.sentiment.annotations.store', $review) }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        @csrf
                        <div class="flex-1">
                            <input
                                type="text"
                                name="notes"
                                value="{{ $myAnnotation?->notes }}"
                                placeholder="Optional annotation note (e.g. mixed sentiment, delivery complaint)..."
                                class="w-full rounded-full border border-line bg-canvas px-4 py-2 text-xs text-ink placeholder:text-ink-muted/70 focus:border-brand-600 focus:outline-none"
                            >
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <button
                                type="submit"
                                name="sentiment_label"
                                value="{{ \App\Enums\SentimentLabel::Positive->value }}"
                                class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition cursor-pointer {{ $myAnnotation?->sentiment_label === \App\Enums\SentimentLabel::Positive ? 'bg-brand-600 text-white shadow-xs ring-2 ring-brand-600/30' : 'bg-green-50 text-green-800 border border-green-200 hover:bg-brand-600 hover:text-white' }}"
                            >
                                &#10003; Positive
                            </button>

                            <button
                                type="submit"
                                name="sentiment_label"
                                value="{{ \App\Enums\SentimentLabel::Negative->value }}"
                                class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition cursor-pointer {{ $myAnnotation?->sentiment_label === \App\Enums\SentimentLabel::Negative ? 'bg-danger text-white shadow-xs ring-2 ring-danger/30' : 'bg-red-50 text-danger border border-red-200 hover:bg-danger hover:text-white' }}"
                            >
                                &#10005; Negative
                            </button>

                            @if ($myAnnotation)
                                <button
                                    type="submit"
                                    form="clear-annotation-{{ $review->id }}"
                                    class="rounded-full px-3 py-2 text-xs font-medium text-ink-muted hover:bg-canvas-subtle hover:text-ink cursor-pointer"
                                >
                                    Clear
                                </button>
                            @endif
                        </div>
                    </form>

                    @if ($myAnnotation)
                        <form id="clear-annotation-{{ $review->id }}" method="POST" action="{{ route('admin.sentiment.annotations.destroy', $review) }}" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </x-card>
            @empty
                <x-empty-state
                    title="{{ $currentStatus === 'unannotated' ? 'All reviews have been annotated!' : 'No reviews found' }}"
                    description="{{ $currentStatus === 'unannotated' ? 'Your ground-truth dataset is up to date. Export the labeled CSV to train your Multinomial Naive Bayes model.' : 'Try adjusting your search or filter selection.' }}"
                >
                    @if ($currentStatus === 'unannotated' && $stats['annotated'] > 0)
                        <x-button :href="route('admin.sentiment.export-labeled')" size="sm">Export Labeled Training CSV</x-button>
                    @endif
                </x-empty-state>
            @endforelse
        </div>

        <div>{{ $reviews->links() }}</div>
    </div>
</x-layouts.admin>
