<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ZmBuahReviewSeeder extends Seeder
{
    /**
     * Seed Google Maps reviews for ZM Buah Purwokerto (50 text reviews from ulasan_zm_buah_lengkap.csv; 50 empty-text rows omitted).
     */
    public function run(): void
    {
        $products = Product::query()->orderBy('id')->get(['id', 'slug']);
        if ($products->isEmpty()) {
            return;
        }

        $productsBySlug = $products->pluck('id', 'slug');
        $productIds = $products->pluck('id')->values()->all();
        $productCount = count($productIds);

        /** @var array<int, array{reviewer: string, rating: int, date: string, text: string, product_slug?: string}> $entries */
        $entries = [
            ['reviewer' => 'Shakes Py', 'rating' => 5, 'date' => '3 tahun lalu', 'text' => 'Buahnya lengkap dan harga terjangkau. Ada paket parsel dan berbagai pilihan madu.'],
            ['reviewer' => 'Urip Sucipto', 'rating' => 5, 'date' => '7 tahun lalu', 'text' => 'Percaya deh, belanja buah di sini ngga dibohongin, jika mangga kurang manis ya mas2 bilang begitu apa adanya, meskipun resikonya kita pulang nggak jadi beli buahnya jg nggak papa kata mas2. Soal harga juga disini sangat kekeluargaan. Namun …', 'product_slug' => 'harumanis-mango'],
            ['reviewer' => 'Mas i', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Buah segar dan harganya relatif wajar. Pelayanan baik. Menerima pembuatan parcel baik paketan maupun ecer isi buahnya ditimbang sesuai permintaan pembeli.'],
            ['reviewer' => 'Harto Tn', 'rating' => 4, 'date' => '3 tahun lalu', 'text' => 'Menyediakan bermacam-macam jenis buah-buahan dengan harga cukup murah, terletak di Jl. Jend. Sudirman Barat tepatnya di sebelah barat Lapangan Porka Purwokerto.'],
            ['reviewer' => 'Rositin Titin', 'rating' => 4, 'date' => '6 bulan lalu', 'text' => 'Lumayan lengkap, murah, pelayanan ramah'],
            ['reviewer' => 'Bhekti_ Art', 'rating' => 5, 'date' => '3 tahun lalu', 'text' => 'Alhamdulillah, sudah dibantu untuk antar parcel, bisa trasfer, pelayanan cepat dan ramah. Makasih ya, semoga semakin sukses dan laris manis, aamiin'],
            ['reviewer' => 'burhan sidqi', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Kemaren beli buah anggurnya seger banget. Pas baru datang kali ya. Semiga dijaga kualitasnya.', 'product_slug' => 'autumn-crisp-seedless-grapes'],
            ['reviewer' => 'Ummary', 'rating' => 5, 'date' => '7 tahun lalu', 'text' => 'Selalu langganan disini, kondisi buah-buahannya baik, jenis variatif, harga bersaing, pelayanan oke'],
            ['reviewer' => 'Hendro Tj.M', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Langganan pelayannya akrab bos Febri dkk'],
            ['reviewer' => 'Prophagandhi Gautama', 'rating' => 5, 'date' => '9 tahun lalu', 'text' => 'beli buah seger seger disini deh... apa lagi jam 10 pagian.. banyak mama cantik jemput anak jadi tambah seger 😄😄 …'],
            ['reviewer' => 'Ninee Rusminingrum', 'rating' => 4, 'date' => '7 tahun lalu', 'text' => 'Buahnya cukup lengkap, kualitasnya bagus..harganya terjangkau.'],
            ['reviewer' => 'agung prasetyo', 'rating' => 4, 'date' => '4 tahun lalu', 'text' => 'Buahnya lumayan lengkap, murah dan segar.'],
            ['reviewer' => 'sugeng riyadi', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Berbagai macam buah. Lengkap dan masih fresh'],
            ['reviewer' => 'Tri Antisto', 'rating' => 5, 'date' => '8 bulan lalu', 'text' => 'Buah nya bagus bagus'],
            ['reviewer' => 'Uji Pribadi', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Mau diet jangan bingung beli buahnya disini saja'],
            ['reviewer' => 'Jessica Stefani', 'rating' => 4, 'date' => '6 tahun lalu', 'text' => 'Harga buah masih relatif .. segerseger juga'],
            ['reviewer' => 'Hendra Marcos', 'rating' => 5, 'date' => '7 tahun lalu', 'text' => 'Tempat buah buahan yang segar, dan harga terjangkau'],
            ['reviewer' => 'ari hidayat', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Menyediakan buah segar berkualitas'],
            ['reviewer' => 'Milo', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Komplit dan fresh smua buahnya'],
            ['reviewer' => 'Teguh Mulyadi', 'rating' => 4, 'date' => '4 tahun lalu', 'text' => 'Ayam Bakar Anie bantarsoka'],
            ['reviewer' => 'FM CHANNEL', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'juz buahnya mantap'],
            ['reviewer' => 'Om Tri Hadiyanto', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Josss. Recomended'],
            ['reviewer' => 'Eka Mei Purwanti', 'rating' => 5, 'date' => '3 tahun lalu', 'text' => 'Complete kinds of fruit with affordable price.'],
            ['reviewer' => 'Penkdjie Abu Azzam', 'rating' => 5, 'date' => '5 tahun lalu', 'text' => 'Murah dan buahnya fresh'],
            ['reviewer' => 'Fraprtwh S.M', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Buah nya seger², pertahankan'],
            ['reviewer' => 'fitri zuhri', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Toko buah langganan'],
            ['reviewer' => 'putriimas', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Harga buah terjangkau, buah juga segar segar'],
            ['reviewer' => 'Arif Kurniawan', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Penjualnya ramah...'],
            ['reviewer' => 'windy nabila', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Buah lengkap dan segar'],
            ['reviewer' => 'Ury Mercurius', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => '👍 …'],
            ['reviewer' => 'Triono Cikembulan', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Segerr banget es buahnya'],
            ['reviewer' => 'Tuduh Sulistowo (Mr.2duh)', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Murah meriah'],
            ['reviewer' => 'MUHAMMAD ZUBAIR', 'rating' => 5, 'date' => '9 bulan lalu', 'text' => 'Joss'],
            ['reviewer' => 'Toto Budiarto', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Langganan'],
            ['reviewer' => 'Taryoko ao', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Aneka buah segar'],
            ['reviewer' => 'rizal FAMILY', 'rating' => 2, 'date' => '6 tahun lalu', 'text' => 'Kurang lengkap'],
            ['reviewer' => 'Soehamdan ST', 'rating' => 3, 'date' => '5 tahun lalu', 'text' => 'Cukup'],
            ['reviewer' => 'lazuardi ara', 'rating' => 4, 'date' => 'setahun lalu', 'text' => 'Sip'],
            ['reviewer' => 'Septiana Ria Mutasi', 'rating' => 4, 'date' => '6 tahun lalu', 'text' => 'Okey'],
            ['reviewer' => 'ismatul m', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'langganan'],
            ['reviewer' => 'A W', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Rekomendasi'],
            ['reviewer' => 'KOKI BOCIL', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'Buah segar'],
            ['reviewer' => 'SimbahR1011N', 'rating' => 4, 'date' => '4 tahun lalu', 'text' => 'Buah hahahaha'],
            ['reviewer' => 'info bos', 'rating' => 4, 'date' => '4 tahun lalu', 'text' => 'Sip'],
            ['reviewer' => 'Abdul Kojah', 'rating' => 5, 'date' => '6 tahun lalu', 'text' => 'langganan'],
            ['reviewer' => 'Reza Maha', 'rating' => 4, 'date' => '5 bulan lalu', 'text' => 'Beli buah 👌 …'],
            ['reviewer' => 'muhammad tajudin', 'rating' => 5, 'date' => '4 tahun lalu', 'text' => 'Mantaap'],
            ['reviewer' => 'FAJARANTENA ELEKTRONIK', 'rating' => 4, 'date' => '5 tahun lalu', 'text' => 'Kita'],
            ['reviewer' => 'Lilian Sandrapradana', 'rating' => 4, 'date' => '7 tahun lalu', 'text' => 'kemenanganrrrr'],
            ['reviewer' => 'Iksan Hidayat', 'rating' => 4, 'date' => '4 tahun lalu', 'text' => 'Sekali lagi'],
        ];

        DB::transaction(function () use ($entries, $productsBySlug, $productIds, $productCount): void {
            foreach ($entries as $index => $entry) {
                $slug = Str::slug($entry['reviewer']) ?: 'reviewer-'.($index + 1);
                $email = "gmaps.{$slug}@zmbuah.test";

                $user = User::query()->firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $entry['reviewer'],
                        'role' => UserRole::Customer,
                        'is_active' => true,
                        'email_verified_at' => now(),
                        'password' => 'password',
                    ],
                );

                $productId = isset($entry['product_slug']) && isset($productsBySlug[$entry['product_slug']])
                    ? (int) $productsBySlug[$entry['product_slug']]
                    : (int) $productIds[$index % $productCount];

                $alreadyExists = Review::query()
                    ->where('user_id', $user->id)
                    ->where('source', 'google_maps')
                    ->where('original_review_text', $entry['text'])
                    ->exists();

                if ($alreadyExists) {
                    continue;
                }

                $timestamp = $this->parseRelativeIndonesianDate($entry['date']);

                $review = new Review([
                    'user_id' => $user->id,
                    'product_id' => $productId,
                    'order_id' => null,
                    'source' => 'google_maps',
                    'rating' => $entry['rating'],
                    'original_review_text' => $entry['text'],
                    'review_text' => $entry['text'],
                    'is_edited' => false,
                    'is_visible' => false,
                ]);
                $review->created_at = $timestamp;
                $review->updated_at = $timestamp;
                $review->save();
            }
        });
    }

    private function parseRelativeIndonesianDate(string $relativeDate): Carbon
    {
        $normalized = Str::lower(trim($relativeDate));

        if ($normalized === 'setahun lalu') {
            return now()->subYear();
        }

        if ($normalized === 'sebulan lalu') {
            return now()->subMonth();
        }

        if (preg_match('/^(\d+)\s+tahun\s+lalu$/', $normalized, $matches) === 1) {
            return now()->subYears((int) $matches[1]);
        }

        if (preg_match('/^(\d+)\s+bulan\s+lalu$/', $normalized, $matches) === 1) {
            return now()->subMonths((int) $matches[1]);
        }

        if (preg_match('/^(\d+)\s+minggu\s+lalu$/', $normalized, $matches) === 1) {
            return now()->subWeeks((int) $matches[1]);
        }

        if (preg_match('/^(\d+)\s+hari\s+lalu$/', $normalized, $matches) === 1) {
            return now()->subDays((int) $matches[1]);
        }

        return now();
    }
}
