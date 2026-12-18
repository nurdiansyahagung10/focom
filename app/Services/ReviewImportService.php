<?php

namespace App\Services;

use App\Enums\SentimentLabel;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReviewAnnotation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReviewImportService
{
    /**
     * Import customer review texts from a CSV file into reviews (and optional review_annotations).
     *
     * @return array{imported: int, annotated: int, skipped: int}
     *
     * @throws ValidationException
     */
    public function import(
        UploadedFile $file,
        User $importer,
        ?Product $defaultProduct = null,
        bool $makeVisible = false,
    ): array {
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            throw ValidationException::withMessages([
                'csv_file' => 'Unable to read the uploaded CSV file.',
            ]);
        }

        try {
            $rawHeaders = fgetcsv($handle);
            if (! is_array($rawHeaders) || $rawHeaders === []) {
                throw ValidationException::withMessages([
                    'csv_file' => 'The CSV file is empty or missing a header row.',
                ]);
            }

            $headers = array_map(function (?string $col): string {
                $clean = preg_replace('/^\xEF\xBB\xBF/', '', (string) $col);

                return strtolower(trim((string) $clean));
            }, $rawHeaders);

            $textIndex = $this->findColumnIndex($headers, ['original_review_text', 'review_text', 'text', 'ulasan']);
            if ($textIndex === null) {
                throw ValidationException::withMessages([
                    'csv_file' => 'CSV must contain a "review_text" (or "original_review_text" / "ulasan") column.',
                ]);
            }

            $ratingIndex = $this->findColumnIndex($headers, ['rating', 'stars', 'bintang']);
            $productSlugIndex = $this->findColumnIndex($headers, ['product_slug', 'slug']);
            $productIdIndex = $this->findColumnIndex($headers, ['product_id']);
            $sentimentIndex = $this->findColumnIndex($headers, ['sentiment_label', 'sentiment', 'label']);

            $fallbackProduct = $defaultProduct ?? Product::query()->orderBy('id')->first();
            if ($fallbackProduct === null) {
                throw ValidationException::withMessages([
                    'default_product_id' => 'At least one product must exist before importing reviews.',
                ]);
            }

            $productsBySlug = Product::query()->pluck('id', 'slug');
            $productsById = Product::query()->pluck('id', 'id');

            $imported = 0;
            $annotated = 0;
            $skipped = 0;

            DB::transaction(function () use (
                $handle,
                $importer,
                $fallbackProduct,
                $makeVisible,
                $textIndex,
                $ratingIndex,
                $productSlugIndex,
                $productIdIndex,
                $sentimentIndex,
                $productsBySlug,
                $productsById,
                &$imported,
                &$annotated,
                &$skipped,
            ): void {
                while (($row = fgetcsv($handle)) !== false) {
                    $rawText = trim((string) ($row[$textIndex] ?? ''));
                    if (mb_strlen($rawText) < 5) {
                        $skipped++;

                        continue;
                    }

                    $productId = $fallbackProduct->id;
                    if ($productSlugIndex !== null && filled($row[$productSlugIndex] ?? null)) {
                        $slug = trim((string) $row[$productSlugIndex]);
                        $productId = $productsBySlug[$slug] ?? $fallbackProduct->id;
                    } elseif ($productIdIndex !== null && filled($row[$productIdIndex] ?? null)) {
                        $candidateId = (int) $row[$productIdIndex];
                        $productId = $productsById[$candidateId] ?? $fallbackProduct->id;
                    }

                    $alreadyExists = Review::query()
                        ->where('product_id', $productId)
                        ->where('source', 'csv_import')
                        ->where('original_review_text', $rawText)
                        ->exists();

                    if ($alreadyExists) {
                        $skipped++;

                        continue;
                    }

                    $rating = 5;
                    if ($ratingIndex !== null && is_numeric($row[$ratingIndex] ?? null)) {
                        $rating = max(1, min(5, (int) $row[$ratingIndex]));
                    }

                    $review = Review::query()->create([
                        'user_id' => $importer->id,
                        'product_id' => $productId,
                        'order_id' => null,
                        'source' => 'csv_import',
                        'rating' => $rating,
                        'original_review_text' => $rawText,
                        'review_text' => $rawText,
                        'is_edited' => false,
                        'is_visible' => $makeVisible,
                    ]);

                    $imported++;

                    if ($sentimentIndex !== null && filled($row[$sentimentIndex] ?? null)) {
                        $parsedLabel = $this->parseSentimentLabel((string) $row[$sentimentIndex]);
                        if ($parsedLabel !== null) {
                            ReviewAnnotation::query()->create([
                                'review_id' => $review->id,
                                'annotator_id' => $importer->id,
                                'sentiment_label' => $parsedLabel,
                                'notes' => 'Imported via CSV',
                                'annotated_at' => now(),
                            ]);
                            $annotated++;
                        }
                    }
                }
            });

            return [
                'imported' => $imported,
                'annotated' => $annotated,
                'skipped' => $skipped,
            ];
        } finally {
            fclose($handle);
        }
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, string>  $candidates
     */
    private function findColumnIndex(array $headers, array $candidates): ?int
    {
        foreach ($candidates as $candidate) {
            $index = array_search($candidate, $headers, true);
            if ($index !== false) {
                return (int) $index;
            }
        }

        return null;
    }

    private function parseSentimentLabel(string $raw): ?SentimentLabel
    {
        return match (strtolower(trim($raw))) {
            'positive', 'positif', 'pos', '1' => SentimentLabel::Positive,
            'negative', 'negatif', 'neg', '0' => SentimentLabel::Negative,
            default => null,
        };
    }
}
