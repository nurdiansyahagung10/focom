<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Seed realistic Indonesian fruit reviews on delivered orders for storefront display and future NLP research.
     */
    public function run(): void
    {
        $entries = [
            ['order' => 'FM-SEED-0001', 'slug' => 'harumanis-mango', 'rating' => 5, 'text' => 'Mangga Harumanisnya manis banget, dagingnya tebal tanpa serat, dan sampai dalam kondisi segar. Pengemasan sangat rapi.'],
            ['order' => 'FM-SEED-0001', 'slug' => 'lembang-highland-strawberries', 'rating' => 4, 'text' => 'Stroberi Lembang segar dan merah merata, rasanya manis segar sedikit asam. Ada dua buah yang agak lembek tapi masih sangat layak makan.'],
            ['order' => 'FM-SEED-0002', 'slug' => 'sweet-fuji-apples', 'rating' => 5, 'text' => 'Apel Fujinya renyah sekali dan manis alami. Pengiriman cepat dan tidak ada buah yang memar sama sekali.'],
            // Note: FM-SEED-0002 valencia-sweet-oranges is intentionally left unreviewed so buyer@freshmart.test can test submitting a review!
            ['order' => 'FM-SEED-0004', 'slug' => 'red-dragon-fruit', 'rating' => 5, 'text' => 'Buah naga merahnya segar, manis, dan ukurannya besar. Anak-anak di rumah suka sekali dibuat jus setiap pagi.'],
            ['order' => 'FM-SEED-0004', 'slug' => 'cavendish-sunpride-banana', 'rating' => 4, 'text' => 'Pisang Cavendish matang merata dan kulitnya mulus. Cocok untuk sarapan sehat keluarga.'],
            ['order' => 'FM-SEED-0006', 'slug' => 'harumanis-mango', 'rating' => 5, 'text' => 'Sudah order kedua kalinya, kualitas mangga selalu konsisten manis dan wangi. Kurir same-day sangat ramah.'],
            ['order' => 'FM-SEED-0006', 'slug' => 'japanese-rock-melon', 'rating' => 5, 'text' => 'Melonnya wangi luar biasa dan daging buahnya lembut manis seperti madu. Harga sepadan dengan kualitas premium.'],
            ['order' => 'FM-SEED-0007', 'slug' => 'lembang-highland-strawberries', 'rating' => 3, 'text' => 'Rasa stroberi cukup segar, namun pengiriman reguler agak terlambat sehingga beberapa buah sedikit berair di bagian bawah.'],
            ['order' => 'FM-SEED-0007', 'slug' => 'jumbo-fresh-blueberries', 'rating' => 5, 'text' => 'Blueberry ukuran jumbo, renyah, tidak asam, dan masih ada lapisan segarnya. Sangat puas belanja di FreshMart.'],
            ['order' => 'FM-SEED-0008', 'slug' => 'sweet-fuji-apples', 'rating' => 2, 'text' => 'Kali ini agak kecewa karena dua apel di dalam paket kulitnya sedikit memar dan rasanya kurang manis dibanding pesanan sebelumnya.'],
            ['order' => 'FM-SEED-0008', 'slug' => 'malang-green-apples', 'rating' => 4, 'text' => 'Apel Malang renyah dan segar, rasa manis asamnya pas banget buat camilan siang hari.'],
            ['order' => 'FM-SEED-0009', 'slug' => 'mixed-berry-breakfast-box', 'rating' => 5, 'text' => 'Paket mix berry sangat praktis untuk oatmeal dan smoothie. Semua buah diterima dingin dan masih segar.'],
            ['order' => 'FM-SEED-0009', 'slug' => 'valencia-sweet-oranges', 'rating' => 4, 'text' => 'Jeruk Valencia banyak airnya dan manis, cocok sekali buat diperas jadi jus jeruk pagi hari.'],
        ];

        $orders = Order::query()
            ->where('status', OrderStatus::Delivered)
            ->with(['items.product'])
            ->whereIn('order_number', collect($entries)->pluck('order')->unique()->all())
            ->get()
            ->keyBy('order_number');

        foreach ($entries as $entry) {
            /** @var ?Order $order */
            $order = $orders->get($entry['order']);
            if ($order === null) {
                continue;
            }

            $item = $order->items->first(fn ($line): bool => $line->product?->slug === $entry['slug']);
            if ($item === null) {
                continue;
            }

            Review::query()->firstOrCreate(
                [
                    'user_id' => $order->user_id,
                    'product_id' => $item->product_id,
                    'order_id' => $order->id,
                ],
                [
                    'rating' => $entry['rating'],
                    'original_review_text' => $entry['text'],
                    'review_text' => $entry['text'],
                    'is_edited' => false,
                    'is_visible' => true,
                ],
            );
        }
    }
}
