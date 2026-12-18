<x-layouts.admin title="AI Sentiment Analysis">
    <div class="space-y-8">
        {{-- Header & Actions --}}
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge :variant="$apiHealth['online'] ? 'success' : 'neutral'">
                        {{ $apiHealth['online'] ? 'ML Service Online' : 'ML Service Offline' }}
                        @if ($apiHealth['model_version'])
                            &middot; v{{ $apiHealth['model_version'] }}
                        @endif
                    </x-badge>
                    <span class="text-[11px] font-medium text-ink-muted">TF-IDF + Multinomial Naive Bayes (3 Classes)</span>
                </div>
                <h2 class="font-display text-2xl sm:text-3xl font-semibold tracking-tight text-ink">
                    Customer Sentiment Analysis
                </h2>
                <p class="max-w-2xl text-sm text-ink-muted">
                    Prediksi sentimen otomatis disimpan terpisah di tabel <code class="font-mono text-xs text-ink">review_sentiments</code> sehingga teks ulasan asli tetap terjaga dan riwayat prediksi antarversi model dapat dibandingkan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($stats['unanalyzed_reviews'] > 0)
                    <form method="POST" action="{{ route('admin.sentiment.analyze-pending') }}">
                        @csrf
                        <x-button type="submit" variant="dark" size="sm">
                            Run AI Analysis ({{ $stats['unanalyzed_reviews'] }})
                        </x-button>
                    </form>
                @endif
                <x-button :href="route('admin.sentiment.annotations.index')" variant="outline" size="sm">
                    Annotation Workspace
                </x-button>
                <x-button :href="route('admin.sentiment.export-labeled')" variant="outline" size="sm">
                    Labeled CSV
                </x-button>
                <x-button :href="route('admin.sentiment.export')" variant="ghost" size="sm">
                    Raw CSV
                </x-button>
            </div>
        </div>

        {{-- Live KPIs --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-kpi-card label="Collected Reviews" :value="number_format($stats['total_reviews'])" helper="Immutable ML records" />
            <x-kpi-card label="Analyzed Reviews" :value="number_format($stats['analyzed_reviews'])" :helper="$stats['unanalyzed_reviews'].' pending analysis'" />
            <x-kpi-card label="Positive" :value="$stats['positive_count'].' ('.$stats['positive_pct'].'%)'" helper="Predicted positive" />
            <x-kpi-card label="Neutral" :value="$stats['neutral_count'].' ('.$stats['neutral_pct'].'%)'" helper="Predicted neutral" />
            <x-kpi-card label="Negative" :value="$stats['negative_count'].' ('.$stats['negative_pct'].'%)'" helper="Predicted negative" />
        </div>

        {{-- 3-Class Distribution + Active Model Card --}}
        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Sentiment Distribution --}}
            <x-card class="lg:col-span-7 space-y-5">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-muted">Overall Prediction Distribution</p>
                        <h3 class="mt-1 text-base font-semibold text-ink">3-Class Sentiment Breakdown</h3>
                    </div>
                    <x-badge variant="brand">{{ number_format($stats['analyzed_reviews']) }} analyzed</x-badge>
                </div>

                <div class="space-y-4">
                    @foreach ([
                        ['label' => 'Positive', 'count' => $stats['positive_count'], 'pct' => $stats['positive_pct'], 'bar' => 'bg-[#3E6B4C]', 'dot' => 'bg-[#3E6B4C]'],
                        ['label' => 'Neutral', 'count' => $stats['neutral_count'], 'pct' => $stats['neutral_pct'], 'bar' => 'bg-[#B8832E]', 'dot' => 'bg-[#B8832E]'],
                        ['label' => 'Negative', 'count' => $stats['negative_count'], 'pct' => $stats['negative_pct'], 'bar' => 'bg-[#B84333]', 'dot' => 'bg-[#B84333]'],
                    ] as $row)
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-2 font-semibold text-ink">
                                    <span class="h-2 w-2 rounded-full {{ $row['dot'] }}"></span>
                                    {{ $row['label'] }}
                                </span>
                                <span class="text-ink-muted tabular-nums">{{ number_format($row['count']) }} &middot; {{ $row['pct'] }}%</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-canvas-subtle">
                                <div class="h-full rounded-full {{ $row['bar'] }} transition-all duration-300" style="width: {{ $row['pct'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-line pt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted">
                    <span>Manual Ground-Truth Annotations: <strong class="text-ink tabular-nums">{{ number_format($stats['annotated_reviews']) }}</strong></span>
                    <a href="{{ route('store-reviews.index') }}" class="font-semibold text-ink underline decoration-line underline-offset-4 hover:decoration-obsidian">
                        Preview Public Store Analysis &rarr;
                    </a>
                </div>
            </x-card>

            {{-- Matte Charcoal Active Model Registry --}}
            <div class="lg:col-span-5 rounded-3xl bg-obsidian p-6 text-[#F5EFE5] border border-obsidian-line flex flex-col justify-between gap-5">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lime-fresh">Model Registry</p>
                    <h3 class="text-lg font-semibold tracking-tight">Active ML Model</h3>
                </div>

                @if ($activeModel)
                    <dl class="space-y-3 text-sm border-y border-obsidian-line py-4">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#EAE0D0]/65">Model</dt>
                            <dd class="font-semibold text-[#F5EFE5]">{{ $activeModel->name }} (v{{ $activeModel->version }})</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#EAE0D0]/65">Algorithm</dt>
                            <dd class="font-mono text-xs text-[#EAE0D0]/90">{{ $activeModel->algorithm }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#EAE0D0]/65">Accuracy</dt>
                            <dd class="font-semibold tabular-nums text-[#F5EFE5]">{{ $activeModel->accuracy !== null ? number_format($activeModel->accuracy * 100, 2).'%' : '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#EAE0D0]/65">Precision / Recall</dt>
                            <dd class="tabular-nums text-[#EAE0D0]/90">
                                {{ $activeModel->precision_score !== null ? number_format($activeModel->precision_score * 100, 1).'%' : '—' }}
                                /
                                {{ $activeModel->recall_score !== null ? number_format($activeModel->recall_score * 100, 1).'%' : '—' }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#EAE0D0]/65">F1 Score</dt>
                            <dd class="font-semibold tabular-nums text-lime-fresh">{{ $activeModel->f1_score !== null ? number_format($activeModel->f1_score * 100, 2).'%' : '—' }}</dd>
                        </div>
                    </dl>
                @else
                    <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-4 text-xs leading-relaxed text-[#EAE0D0]/75">
                        Belum ada model yang terdaftar di <code class="font-mono text-lime-fresh">sentiment_models</code>. Klik <strong>Run AI Analysis</strong> saat FastAPI aktif untuk otomatis mendaftarkan model versi terbaru.
                    </div>
                @endif

                <div class="flex items-center justify-between text-xs text-[#EAE0D0]/65">
                    <span>Endpoint: <code class="font-mono text-[#EAE0D0]/85">{{ config('services.sentiment.url') }}</code></span>
                </div>
            </div>
        </div>

        {{-- Visualisasi Lanjutan: Tren Sentimen per Bulan + Perbandingan Performa Model (Chart.js) --}}
        <div
            class="grid gap-6 lg:grid-cols-12"
            x-data="{
                init() {
                    if (!window.Chart) {
                        return;
                    }

                    const trend = @js($monthlyTrend);
                    const comparison = @js($modelComparison);

                    if (this.$refs.sentimentTrendChart) {
                        new window.Chart(this.$refs.sentimentTrendChart, {
                            type: 'line',
                            data: {
                                labels: trend.labels,
                                datasets: [
                                    {
                                        label: 'Positif',
                                        data: trend.positive,
                                        borderColor: '#3E6B4C',
                                        backgroundColor: 'rgba(62, 107, 76, 0.14)',
                                        fill: true,
                                        tension: 0.35,
                                        pointRadius: 4,
                                        pointBackgroundColor: '#3E6B4C',
                                    },
                                    {
                                        label: 'Netral',
                                        data: trend.neutral,
                                        borderColor: '#B8832E',
                                        backgroundColor: 'rgba(184, 131, 46, 0.12)',
                                        fill: true,
                                        tension: 0.35,
                                        pointRadius: 4,
                                        pointBackgroundColor: '#B8832E',
                                    },
                                    {
                                        label: 'Negatif',
                                        data: trend.negative,
                                        borderColor: '#B84333',
                                        backgroundColor: 'rgba(184, 67, 51, 0.12)',
                                        fill: true,
                                        tension: 0.35,
                                        pointRadius: 4,
                                        pointBackgroundColor: '#B84333',
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: { mode: 'index', intersect: false },
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: { boxWidth: 10, usePointStyle: true, padding: 16, color: '#686259' },
                                    },
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: { precision: 0, color: '#686259' },
                                        grid: { color: '#DFD5C5' },
                                    },
                                    x: {
                                        ticks: { color: '#686259' },
                                        grid: { display: false },
                                    },
                                },
                            },
                        });
                    }

                    if (this.$refs.modelComparisonChart && comparison.labels.length > 0) {
                        new window.Chart(this.$refs.modelComparisonChart, {
                            type: 'bar',
                            data: {
                                labels: comparison.labels,
                                datasets: [
                                    {
                                        label: 'Accuracy',
                                        data: comparison.accuracy,
                                        backgroundColor: '#181A18',
                                        borderRadius: 6,
                                        maxBarThickness: 24,
                                    },
                                    {
                                        label: 'Precision',
                                        data: comparison.precision,
                                        backgroundColor: '#3E6B4C',
                                        borderRadius: 6,
                                        maxBarThickness: 24,
                                    },
                                    {
                                        label: 'Recall',
                                        data: comparison.recall,
                                        backgroundColor: '#B8832E',
                                        borderRadius: 6,
                                        maxBarThickness: 24,
                                    },
                                    {
                                        label: 'F1 Score',
                                        data: comparison.f1,
                                        backgroundColor: '#DED1BC',
                                        borderRadius: 6,
                                        maxBarThickness: 24,
                                    },
                                ],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: { boxWidth: 10, usePointStyle: true, padding: 14, color: '#686259' },
                                    },
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        max: 100,
                                        ticks: { callback: (val) => val + '%', color: '#686259' },
                                        grid: { color: '#DFD5C5' },
                                    },
                                    x: {
                                        ticks: { color: '#686259' },
                                        grid: { display: false },
                                    },
                                },
                            },
                        });
                    }
                },
            }"
        >
            {{-- Grafik Tren Sentimen Bulanan --}}
            <x-card class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-muted">Tren 6 Bulan Terakhir</p>
                        <h3 class="mt-0.5 text-base font-semibold text-ink">Tren Sentimen per Bulan</h3>
                    </div>
                    <x-badge variant="brand">Positif &middot; Netral &middot; Negatif</x-badge>
                </div>
                <div class="h-64">
                    <canvas x-ref="sentimentTrendChart"></canvas>
                </div>
            </x-card>

            {{-- Grafik Perbandingan Performa Antarversi Model --}}
            <x-card class="lg:col-span-5 space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-muted">Evaluasi Model</p>
                        <h3 class="mt-0.5 text-base font-semibold text-ink">Perbandingan Performa Versi Model</h3>
                    </div>
                    <x-badge variant="brand">{{ $modelVersions->count() }} versi</x-badge>
                </div>

                @if ($modelVersions->isNotEmpty())
                    <div class="h-64">
                        <canvas x-ref="modelComparisonChart"></canvas>
                    </div>
                @else
                    <div class="flex h-64 items-center justify-center text-xs text-ink-muted">
                        Belum ada versi model yang tercatat untuk dibandingkan.
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Tabel Perbandingan Antarversi Model --}}
        @if ($modelVersions->isNotEmpty())
            <x-card padding="p-0" class="overflow-hidden">
                <div class="flex items-center justify-between gap-4 border-b border-line px-6 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-ink">Riwayat &amp; Perbandingan Versi Model ML</h3>
                        <p class="text-xs text-ink-muted">Perbandingan metrik evaluasi dan jumlah prediksi pada setiap versi model di <code class="font-mono">sentiment_models</code>.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line bg-canvas-subtle/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                            <tr>
                                <th class="px-6 py-3.5">Model &amp; Versi</th>
                                <th class="px-6 py-3.5">Accuracy</th>
                                <th class="px-6 py-3.5">Precision</th>
                                <th class="px-6 py-3.5">Recall</th>
                                <th class="px-6 py-3.5">F1 Score</th>
                                <th class="px-6 py-3.5">Prediksi</th>
                                <th class="px-6 py-3.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($modelVersions as $model)
                                <tr class="hover:bg-canvas/60">
                                    <td class="px-6 py-3.5">
                                        <p class="font-semibold text-ink">{{ $model->name }} <span class="font-mono text-xs text-ink-muted">v{{ $model->version }}</span></p>
                                        <p class="font-mono text-[11px] text-ink-muted">{{ $model->algorithm }}</p>
                                    </td>
                                    <td class="px-6 py-3.5 font-semibold text-ink tabular-nums">{{ $model->accuracy !== null ? number_format($model->accuracy * 100, 2).'%' : '—' }}</td>
                                    <td class="px-6 py-3.5 text-ink-muted tabular-nums">{{ $model->precision_score !== null ? number_format($model->precision_score * 100, 2).'%' : '—' }}</td>
                                    <td class="px-6 py-3.5 text-ink-muted tabular-nums">{{ $model->recall_score !== null ? number_format($model->recall_score * 100, 2).'%' : '—' }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-ink tabular-nums">{{ $model->f1_score !== null ? number_format($model->f1_score * 100, 2).'%' : '—' }}</td>
                                    <td class="px-6 py-3.5 text-ink tabular-nums">{{ number_format($model->predictions_count) }}</td>
                                    <td class="px-6 py-3.5 text-right">
                                        <x-badge :variant="$model->is_active ? 'success' : 'neutral'">
                                            {{ $model->is_active ? 'Aktif' : 'Arsip' }}
                                        </x-badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>
        @endif

        {{-- Recent Predictions Table --}}
        <x-card padding="p-0" class="overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-line px-6 py-4">
                <div>
                    <h3 class="text-base font-semibold text-ink">Recent Sentiment Predictions</h3>
                    <p class="text-xs text-ink-muted">Latest records saved in <code class="font-mono">review_sentiments</code> with confidence &amp; class probabilities.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-canvas-subtle/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Review</th>
                            <th class="px-6 py-3.5">Prediction</th>
                            <th class="px-6 py-3.5">Confidence</th>
                            <th class="px-6 py-3.5">Probabilities</th>
                            <th class="px-6 py-3.5 text-right">Model</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentPredictions as $prediction)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-6 py-4 max-w-md">
                                    <p class="font-semibold text-ink">
                                        {{ $prediction->review?->isStoreReview() ? 'Store Review' : ($prediction->review?->product?->name ?? 'Review #'.$prediction->review_id) }}
                                    </p>
                                    <p class="mt-0.5 line-clamp-1 text-xs text-ink-muted">{{ $prediction->review?->original_review_text }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$prediction->sentiment_label->badgeVariant()">
                                        {{ $prediction->sentiment_label->label() }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 font-semibold text-ink tabular-nums">
                                    {{ number_format($prediction->confidence_score * 100, 1) }}%
                                </td>
                                <td class="px-6 py-4 text-xs text-ink-muted tabular-nums">
                                    @if (is_array($prediction->probabilities) && $prediction->probabilities !== [])
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($prediction->probabilities as $cls => $prob)
                                                <span>{{ ucfirst((string) $cls) }}: <strong class="text-ink">{{ number_format((float) $prob * 100, 0) }}%</strong></span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-mono text-xs text-ink-muted">
                                    v{{ $prediction->model_version }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-xs text-ink-muted">
                                    No predictions stored yet. Start <code class="font-mono text-ink">ml-service</code> and click <strong>Run AI Analysis</strong> above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-layouts.admin>
