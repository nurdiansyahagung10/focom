<x-layouts.admin title="AI Sentiment Analysis (Research Module)">
    <div class="space-y-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <x-badge variant="lime">Future Thesis Extension Ready</x-badge>
                <h2 class="mt-2 font-display text-2xl font-semibold text-ink">Customer Sentiment Analysis Dashboard</h2>
                <p class="mt-1 max-w-2xl text-sm text-ink-muted">
                    Structured review storage, manual ground-truth annotation (`review_annotations`), model registry (`sentiment_models`), and prediction storage (`review_sentiments`) are ready for Python FastAPI + Sastrawi + TF-IDF + Multinomial Naive Bayes integration.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <x-button :href="route('admin.sentiment.annotations.index')" size="md">
                    Open Annotation Workspace
                </x-button>
                <x-button :href="route('admin.sentiment.export-labeled')" variant="outline" size="md">
                    Export Labeled CSV
                </x-button>
                <x-button :href="route('admin.sentiment.export')" variant="ghost" size="md">
                    Raw CSV
                </x-button>
            </div>
        </div>

        {{-- Live Dataset & Prediction KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-kpi-card label="Collected Reviews" :value="number_format($stats['total_reviews'])" helper="Immutable ML records" />
            <x-kpi-card label="Manual Annotations" :value="number_format($stats['annotated_reviews'])" helper="Gold training labels" />
            <x-kpi-card label="Analyzed Reviews" :value="number_format($stats['analyzed_reviews'])" helper="Model predictions" />
            <x-kpi-card label="Positive Sentiment" :value="$stats['positive_count'].' ('.$stats['positive_pct'].'%)'" helper="Predicted positive" />
            <x-kpi-card label="Negative Sentiment" :value="$stats['negative_count'].' ('.$stats['negative_pct'].'%)'" helper="Predicted negative" />
        </div>

        {{-- Planned Pipeline Overview --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <x-card class="lg:col-span-7 space-y-4">
                <h3 class="text-base font-semibold text-ink">Planned Multinomial Naive Bayes Pipeline</h3>
                <ol class="grid gap-2.5 sm:grid-cols-2 text-sm text-ink-muted">
                    @foreach ([
                        '1. Export immutable review texts (CSV / API)',
                        '2. Independent manual sentiment annotation',
                        '3. Data cleaning & noise removal',
                        '4. Case folding & tokenization',
                        '5. Indonesian stopword removal',
                        '6. Stemming with Sastrawi NLP',
                        '7. TF-IDF numerical feature extraction',
                        '8. Train Multinomial Naive Bayes classifier',
                        '9. Evaluate Accuracy, Precision, Recall, F1',
                        '10. Serve predictions via Python FastAPI REST API',
                    ] as $step)
                        <li class="rounded-2xl border border-line bg-canvas px-3.5 py-2.5 text-xs font-medium text-ink">
                            {{ $step }}
                        </li>
                    @endforeach
                </ol>
            </x-card>

            <x-card class="lg:col-span-5 space-y-4">
                <h3 class="text-base font-semibold text-ink">Active ML Model Status</h3>
                @if ($activeModel)
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink-muted">Model</dt><dd class="font-semibold">{{ $activeModel->name }} ({{ $activeModel->version }})</dd></div>
                        <div class="flex justify-between"><dt class="text-ink-muted">Algorithm</dt><dd>{{ $activeModel->algorithm }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink-muted">Accuracy</dt><dd class="tabular-nums">{{ $activeModel->accuracy ? number_format($activeModel->accuracy * 100, 2).'%' : '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink-muted">F1 Score</dt><dd class="tabular-nums">{{ $activeModel->f1_score ? number_format($activeModel->f1_score * 100, 2).'%' : '—' }}</dd></div>
                    </dl>
                @else
                    <x-empty-state
                        title="No ML model deployed yet"
                        description="Use the CSV export button above to prepare your thesis dataset, then connect your FastAPI service via SentimentAnalyzerInterface."
                    />
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.admin>
