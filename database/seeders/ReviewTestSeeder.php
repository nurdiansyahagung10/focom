<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ReviewTestSeeder extends Seeder
{
    private const string DUMP_SOURCE = 'dump_test';

    /**
     * Seed 1,000 dummy dump reviews & ratings from ml-service/datasets/raw/reviews_test.csv.
     * Kept separate from ReviewSeeder and ZmBuahReviewSeeder so real/demo data is untouched.
     */
    public function run(): void
    {
        $csvPath = base_path('ml-service/datasets/raw/reviews_test.csv');

        if (! is_file($csvPath)) {
            $this->command?->error("Dataset file not found: {$csvPath}");

            return;
        }

        $products = Product::query()->orderBy('id')->get(['id', 'name']);

        if ($products->isEmpty()) {
            $this->command?->warn('No products found. Run ProductSeeder first before ReviewTestSeeder.');

            return;
        }

        $productsByName = $products->pluck('id', 'name');
        $productIds = $products->pluck('id')->values()->all();
        $productCount = count($productIds);

        $rows = $this->readCsvRows($csvPath);

        if ($rows === []) {
            $this->command?->warn('No valid rows found in reviews_test.csv.');

            return;
        }

        DB::transaction(function () use ($rows, $productsByName, $productIds, $productCount): void {
            $userMap = $this->resolveDumpUsers($rows);

            Review::query()
                ->where('source', self::DUMP_SOURCE)
                ->delete();

            $records = [];

            foreach ($rows as $index => $row) {
                $csvUserId = (int) $row['user_id'];
                $userId = $userMap[$csvUserId] ?? null;

                if ($userId === null) {
                    continue;
                }

                $productId = isset($productsByName[$row['product_name']])
                    ? (int) $productsByName[$row['product_name']]
                    : (int) $productIds[$index % $productCount];

                $timestamp = Carbon::parse($row['created_at'])->toDateTimeString();
                $text = trim($row['original_review_text']);

                $records[] = [
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'order_id' => null,
                    'source' => self::DUMP_SOURCE,
                    'rating' => (int) $row['rating'],
                    'original_review_text' => $text,
                    'review_text' => $text,
                    'is_edited' => false,
                    'is_visible' => true,
                    'moderation_note' => null,
                    'edited_at' => null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            foreach (array_chunk($records, 200) as $chunk) {
                Review::query()->insert($chunk);
            }
        });

        $this->command?->info('Seeded '.count($rows).' dump test reviews (source: '.self::DUMP_SOURCE.').');
    }

    /**
     * @return list<array{
     *     review_id: string,
     *     user_id: string,
     *     product_id: string,
     *     product_name: string,
     *     order_id: string,
     *     rating: string,
     *     original_review_text: string,
     *     created_at: string
     * }>
     */
    private function readCsvRows(string $csvPath): array
    {
        $handle = fopen($csvPath, 'rb');

        if ($handle === false) {
            return [];
        }

        $header = fgetcsv($handle);

        if (! is_array($header)) {
            fclose($handle);

            return [];
        }

        $header = array_map(static fn (?string $column): string => trim((string) $column), $header);
        $rows = [];

        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) !== count($header)) {
                continue;
            }

            /** @var array<string, string> $row */
            $row = array_combine($header, array_map(static fn (?string $value): string => (string) $value, $data));

            if (($row['original_review_text'] ?? '') === '' || ($row['rating'] ?? '') === '') {
                continue;
            }

            $rows[] = [
                'review_id' => $row['review_id'],
                'user_id' => $row['user_id'],
                'product_id' => $row['product_id'],
                'product_name' => $row['product_name'],
                'order_id' => $row['order_id'],
                'rating' => $row['rating'],
                'original_review_text' => $row['original_review_text'],
                'created_at' => $row['created_at'],
            ];
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Ensure dummy reviewer accounts exist and return a map of CSV user_id => database user_id.
     *
     * @param  list<array{user_id: string}>  $rows
     * @return array<int, int>
     */
    private function resolveDumpUsers(array $rows): array
    {
        $csvUserIds = array_values(array_unique(array_map(
            static fn (array $row): int => (int) $row['user_id'],
            $rows,
        )));

        $emailsByCsvId = [];
        foreach ($csvUserIds as $csvUserId) {
            $emailsByCsvId[$csvUserId] = "dump.reviewer.{$csvUserId}@freshmart.test";
        }

        $existingByEmail = User::query()
            ->whereIn('email', array_values($emailsByCsvId))
            ->pluck('id', 'email')
            ->all();

        $now = now()->toDateTimeString();
        $hashedPassword = Hash::make('password');
        $missingUsers = [];

        foreach ($emailsByCsvId as $csvUserId => $email) {
            if (isset($existingByEmail[$email])) {
                continue;
            }

            $missingUsers[] = [
                'name' => "Dump Reviewer {$csvUserId}",
                'email' => $email,
                'role' => UserRole::Customer->value,
                'is_active' => true,
                'email_verified_at' => $now,
                'password' => $hashedPassword,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($missingUsers !== []) {
            User::query()->insert($missingUsers);

            $existingByEmail = User::query()
                ->whereIn('email', array_values($emailsByCsvId))
                ->pluck('id', 'email')
                ->all();
        }

        $userMap = [];
        foreach ($emailsByCsvId as $csvUserId => $email) {
            if (isset($existingByEmail[$email])) {
                $userMap[$csvUserId] = (int) $existingByEmail[$email];
            }
        }

        return $userMap;
    }
}
