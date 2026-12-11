<?php

namespace Database\Seeders;

use App\Enums\ProductUnit;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed 24 realistic fruit products across all FreshMart categories.
     */
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');
        $sellerId = User::query()
            ->where('email', 'seller@freshmart.test')
            ->value('id')
            ?? User::query()->where('role', UserRole::Admin)->value('id');

        $products = [
            // Tropical Fruits (5)
            [
                'category' => 'tropical-fruits',
                'name' => 'Harumanis Mango',
                'slug' => 'harumanis-mango',
                'sku' => 'FM-TRP-001',
                'short_description' => 'Fragrant, fiber-free Probolinggo mango with rich honey sweetness.',
                'description' => 'Hand-selected from Probolinggo orchards at optimal maturity. Harumanis mangoes offer velvety golden flesh, unmistakable tropical aroma, and naturally sweet flavor ideal for fresh slicing or smoothies.',
                'specifications' => ['Origin' => 'Probolinggo, East Java', 'Taste Profile' => 'Rich honey sweet, aromatic', 'Storage' => 'Room temp until ripe, then 5°C', 'Average Size' => '2–3 fruits per kg'],
                'price' => 38000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 45,
                'sold_count' => 312,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1601493700631-2b16ec4b4716?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'tropical-fruits',
                'name' => 'Red Dragon Fruit',
                'slug' => 'red-dragon-fruit',
                'sku' => 'FM-TRP-002',
                'short_description' => 'Vibrant magenta flesh packed with fiber and refreshing mild sweetness.',
                'description' => 'Grown organically in Banyuwangi, our Red Dragon Fruit features brilliant ruby-red flesh with delicate crunchy seeds. Naturally hydrating and rich in antioxidants.',
                'specifications' => ['Origin' => 'Banyuwangi, East Java', 'Taste Profile' => 'Mildly sweet, crisp & juicy', 'Storage' => 'Refrigerate up to 7 days', 'Average Size' => '2 fruits per kg'],
                'price' => 28000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 52,
                'sold_count' => 245,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1527325678964-54921661f888?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'tropical-fruits',
                'name' => 'Cavendish Sunpride Banana',
                'slug' => 'cavendish-sunpride-banana',
                'sku' => 'FM-TRP-003',
                'short_description' => 'Creamy, evenly ripened Cavendish bananas for daily energy.',
                'description' => 'Freshly harvested from Lampung plantations and ripened in temperature-controlled rooms for smooth yellow skin and creamy, sweet texture.',
                'specifications' => ['Origin' => 'Lampung, Sumatra', 'Taste Profile' => 'Creamy & sweet', 'Storage' => 'Cool dry place', 'Average Size' => '6–8 fingers per kg'],
                'price' => 24000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 68,
                'sold_count' => 410,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'tropical-fruits',
                'name' => 'Honey Pineapple Subang',
                'slug' => 'honey-pineapple-subang',
                'sku' => 'FM-TRP-004',
                'short_description' => 'Golden sweet Subang pineapple with low acidity and juicy core.',
                'description' => 'Famous for its tender golden flesh and gentle sweetness that will not sting the tongue. Great served chilled, grilled, or blended into fresh juice.',
                'specifications' => ['Origin' => 'Subang, West Java', 'Taste Profile' => 'Honey sweet, low acidity', 'Storage' => 'Refrigerate after cutting', 'Weight' => 'Approx. 900g per piece'],
                'price' => 22000,
                'unit' => ProductUnit::Piece,
                'unit_weight_grams' => 900,
                'stock' => 34,
                'sold_count' => 178,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'tropical-fruits',
                'name' => 'California Sweet Papaya',
                'slug' => 'california-sweet-papaya',
                'sku' => 'FM-TRP-005',
                'short_description' => 'Firm orange-red flesh with thick sweet walls and smooth finish.',
                'description' => 'Locally cultivated California-variety papaya prized for its compact size, vibrant deep-orange flesh, and naturally sweet digestive goodness.',
                'specifications' => ['Origin' => 'Bogor, West Java', 'Taste Profile' => 'Clean, mellow sweetness', 'Storage' => 'Refrigerate once ripe', 'Weight' => 'Approx. 1.2 kg per piece'],
                'price' => 19000,
                'unit' => ProductUnit::Piece,
                'unit_weight_grams' => 1200,
                'stock' => 29,
                'sold_count' => 154,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1517282009859-f000ec3b26fe?auto=format&fit=crop&w=900&q=80',
                ],
            ],

            // Citrus Fruits (5)
            [
                'category' => 'citrus-fruits',
                'name' => 'Valencia Sweet Oranges',
                'slug' => 'valencia-sweet-oranges',
                'sku' => 'FM-CTR-001',
                'short_description' => 'Thin-skinned, ultra-juicy oranges bursting with bright citrus flavor.',
                'description' => 'Selected for high juice content and balanced sweet-tangy flavor. Ideal for morning freshly squeezed orange juice or healthy snacking.',
                'specifications' => ['Origin' => 'Batu, East Java', 'Taste Profile' => 'Bright sweet-tangy, very juicy', 'Storage' => 'Refrigerate up to 14 days', 'Average Size' => '5–6 oranges per kg'],
                'price' => 29000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 60,
                'sold_count' => 289,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'citrus-fruits',
                'name' => 'Sunkist Navel Oranges',
                'slug' => 'sunkist-navel-oranges',
                'sku' => 'FM-CTR-002',
                'short_description' => 'Seedless, easy-to-peel premium navel oranges with firm segments.',
                'description' => 'Sweet, crisp, and completely seedless navel oranges imported in cold storage to preserve peak vitamin C and vibrant citrus aroma.',
                'specifications' => ['Origin' => 'Imported Premium Grade', 'Taste Profile' => 'Sweet, low acidity, seedless', 'Storage' => 'Refrigerate at 4°C–8°C', 'Average Size' => '4–5 oranges per kg'],
                'price' => 48000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 38,
                'sold_count' => 204,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1582979512210-99b6a53386f9?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'citrus-fruits',
                'name' => 'Santang Honey Mandarins',
                'slug' => 'santang-honey-mandarins',
                'sku' => 'FM-CTR-003',
                'short_description' => 'Bite-sized sweet mandarins with loose skin and fragrant segments.',
                'description' => 'Family-favorite mini mandarins that peel effortlessly in seconds. Sweet, tender, and refreshing straight from the refrigerator.',
                'specifications' => ['Origin' => 'Highland Orchard Selection', 'Taste Profile' => 'Sweet honey citrus', 'Storage' => 'Keep chilled', 'Pack Size' => '500g net pack'],
                'price' => 35000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 500,
                'stock' => 42,
                'sold_count' => 267,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'citrus-fruits',
                'name' => 'California Yellow Lemons',
                'slug' => 'california-yellow-lemons',
                'sku' => 'FM-CTR-004',
                'short_description' => 'Zesty, aromatic yellow lemons for infused water, tea, and cooking.',
                'description' => 'Bright yellow lemons with fragrant zest and generous tart juice. Perfect for honey-lemon morning drinks, dressings, and baking.',
                'specifications' => ['Origin' => 'Selected Import Grade', 'Taste Profile' => 'Crisp, zesty, bright tartness', 'Storage' => 'Refrigerate up to 2 weeks', 'Pack Size' => '500g (3–4 lemons)'],
                'price' => 26000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 500,
                'stock' => 49,
                'sold_count' => 193,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1590502593747-42a996133562?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'citrus-fruits',
                'name' => 'Fresh Organic Key Limes',
                'slug' => 'fresh-organic-key-limes',
                'sku' => 'FM-CTR-005',
                'short_description' => 'Aromatic green limes essential for sambal, marinades, and iced drinks.',
                'description' => 'Freshly picked pesticide-free local limes with vibrant green skin and intense citrus perfume.',
                'specifications' => ['Origin' => 'Garut, West Java', 'Taste Profile' => 'Sharp, aromatic, refreshing', 'Storage' => 'Refrigerate in crisper', 'Weight' => '500g pack'],
                'price' => 15000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 500,
                'stock' => 75,
                'sold_count' => 142,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1582281298055-e25b84a30b0b?auto=format&fit=crop&w=900&q=80',
                ],
            ],

            // Berries (5)
            [
                'category' => 'berries',
                'name' => 'Lembang Highland Strawberries',
                'slug' => 'lembang-highland-strawberries',
                'sku' => 'FM-BRY-001',
                'short_description' => 'Sweet-tart ruby strawberries harvested every dawn in Lembang.',
                'description' => 'Hand-picked in the cool mountain air of Lembang and packed gently in ventilated clamshells to keep every berry firm, glossy, and aromatic.',
                'specifications' => ['Origin' => 'Lembang, West Java', 'Taste Profile' => 'Sweet-tart, juicy berry aroma', 'Storage' => 'Refrigerate immediately, wash before eating', 'Pack Size' => '250g clamshell pack'],
                'price' => 32000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 250,
                'stock' => 28,
                'sold_count' => 340,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1587393855524-087f83d95bc9?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'berries',
                'name' => 'Jumbo Fresh Blueberries',
                'slug' => 'jumbo-fresh-blueberries',
                'sku' => 'FM-BRY-002',
                'short_description' => 'Plump, crisp blueberries bursting with antioxidant-rich sweetness.',
                'description' => 'Air-flown jumbo blueberries with powdery natural bloom and satisfying snap. Delicious over yogurt bowls, oatmeal, or eaten by the handful.',
                'specifications' => ['Origin' => 'Australia / Peru Cold Chain', 'Taste Profile' => 'Sweet, crisp skin', 'Storage' => 'Keep chilled at 2°C–4°C', 'Pack Size' => '125g punnet'],
                'price' => 54000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 125,
                'stock' => 7,
                'sold_count' => 221,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1498557850523-fd3d118b962e?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'berries',
                'name' => 'Fresh Red Raspberries',
                'slug' => 'fresh-red-raspberries',
                'sku' => 'FM-BRY-003',
                'short_description' => 'Delicate velvety raspberries with floral sweetness and bright tang.',
                'description' => 'Carefully chilled raspberries prized by pastry chefs and smoothie lovers alike for their vivid color and refined tart-sweet balance.',
                'specifications' => ['Origin' => 'Cool-Climate Harvest', 'Taste Profile' => 'Floral, bright tart-sweet', 'Storage' => 'Best enjoyed within 3 days', 'Pack Size' => '125g punnet'],
                'price' => 62000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 125,
                'stock' => 5,
                'sold_count' => 118,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1577069861033-55d04cec4ef5?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'berries',
                'name' => 'Sweet Blackberries',
                'slug' => 'sweet-blackberries',
                'sku' => 'FM-BRY-004',
                'short_description' => 'Deep glossy blackberries rich in vitamin C and natural anthocyanins.',
                'description' => 'Juicy, full-bodied blackberries harvested at deep purple-black ripeness for rich berry flavor without excessive sourness.',
                'specifications' => ['Origin' => 'Highland Berry Farm', 'Taste Profile' => 'Rich, earthy berry sweetness', 'Storage' => 'Refrigerate at 2°C–4°C', 'Pack Size' => '125g punnet'],
                'price' => 58000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 125,
                'stock' => 16,
                'sold_count' => 94,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'berries',
                'name' => 'Mixed Berry Breakfast Box',
                'slug' => 'mixed-berry-breakfast-box',
                'sku' => 'FM-BRY-005',
                'short_description' => 'Curated trio of strawberries, blueberries, and blackberries in one box.',
                'description' => 'Ready-to-enjoy antioxidant medley curated every morning. Ideal for smoothie bowls, pancakes, or gifting to health-conscious friends.',
                'specifications' => ['Contents' => 'Strawberries, Blueberries, Blackberries', 'Taste Profile' => 'Balanced sweet & tangy medley', 'Storage' => 'Keep refrigerated', 'Pack Size' => '300g box'],
                'price' => 75000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 300,
                'stock' => 14,
                'sold_count' => 165,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1563746098251-d35aef196e83?auto=format&fit=crop&w=900&q=80',
                ],
            ],

            // Apples & Pears (5)
            [
                'category' => 'apples-and-pears',
                'name' => 'Sweet Fuji Apples',
                'slug' => 'sweet-fuji-apples',
                'sku' => 'FM-APL-001',
                'short_description' => 'Dense, honey-crisp Fuji apples with refreshing snap in every bite.',
                'description' => 'Crisp, juicy, and naturally sweet Fuji apples stored in optimal humidity so every bite delivers a satisfying crunch.',
                'specifications' => ['Origin' => 'Premium Orchard Selection', 'Taste Profile' => 'Honey sweet, super crunchy', 'Storage' => 'Refrigerate up to 3 weeks', 'Average Size' => '4–5 apples per kg'],
                'price' => 45000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 54,
                'sold_count' => 298,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'apples-and-pears',
                'name' => 'Malang Green Apples',
                'slug' => 'malang-green-apples',
                'sku' => 'FM-APL-002',
                'short_description' => 'Crisp local Malang apples with bright sweet-tart highland crunch.',
                'description' => 'Iconic East Java highland apples beloved for their snappy texture and refreshing balance of sweetness and gentle acidity.',
                'specifications' => ['Origin' => 'Batu Malang, East Java', 'Taste Profile' => 'Crisp, sweet-tart', 'Storage' => 'Refrigerate in crisper', 'Average Size' => '6–7 apples per kg'],
                'price' => 34000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 46,
                'sold_count' => 187,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'apples-and-pears',
                'name' => 'Washington Red Delicious Apples',
                'slug' => 'washington-red-delicious-apples',
                'sku' => 'FM-APL-003',
                'short_description' => 'Deep crimson apples with mild sweetness and juicy white flesh.',
                'description' => 'Classic deep-red apples with gentle floral sweetness and tender crisp flesh—great for school lunches and fruit platters.',
                'specifications' => ['Origin' => 'Washington, USA', 'Taste Profile' => 'Mildly sweet, aromatic', 'Storage' => 'Refrigerate at 4°C', 'Average Size' => '5 apples per kg'],
                'price' => 49000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 33,
                'sold_count' => 162,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1570913149827-d2ac84ab3f9a?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'apples-and-pears',
                'name' => 'Golden Sweet Pears',
                'slug' => 'golden-sweet-pears',
                'sku' => 'FM-APL-004',
                'short_description' => 'Ultra-juicy Asian golden pears with cooling crispness and honey notes.',
                'description' => 'Naturally hydrating golden-skinned pears prized for their crisp texture, clean floral sweetness, and thirst-quenching juiciness.',
                'specifications' => ['Origin' => 'Selected Cold-Chain Import', 'Taste Profile' => 'Crisp, watery-sweet, floral', 'Storage' => 'Refrigerate up to 2 weeks', 'Average Size' => '3–4 pears per kg'],
                'price' => 42000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 40,
                'sold_count' => 214,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1514756331096-242fdeb70d4a?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'apples-and-pears',
                'name' => 'Packham Green Pears',
                'slug' => 'packham-green-pears',
                'sku' => 'FM-APL-005',
                'short_description' => 'Buttery-soft European-style green pears with rich perfumed flavor.',
                'description' => 'Ripen on your counter for 1–2 days for melt-in-the-mouth buttery sweetness, or enjoy crisp straight from the chiller.',
                'specifications' => ['Origin' => 'Australia / South Africa', 'Taste Profile' => 'Rich, buttery, aromatic', 'Storage' => 'Ripen at room temp, chill when soft', 'Average Size' => '4–5 pears per kg'],
                'price' => 46000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 27,
                'sold_count' => 129,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?auto=format&fit=crop&w=900&q=80',
                ],
            ],

            // Seasonal Fruits (4)
            [
                'category' => 'seasonal-fruits',
                'name' => 'Autumn Crisp Seedless Grapes',
                'slug' => 'autumn-crisp-seedless-grapes',
                'sku' => 'FM-SSN-001',
                'short_description' => 'Jumbo green seedless grapes with explosive snap and muscat sweetness.',
                'description' => 'Firm, bright-green seedless grapes renowned for their ultra-crunchy bite and delicate sweet muscat aroma.',
                'specifications' => ['Origin' => 'Seasonal Cold-Chain Selection', 'Taste Profile' => 'Sweet, ultra-crisp, seedless', 'Storage' => 'Keep chilled, rinse before serving', 'Pack Size' => '500g pack'],
                'price' => 56000,
                'unit' => ProductUnit::Pack,
                'unit_weight_grams' => 500,
                'stock' => 31,
                'sold_count' => 276,
                'is_featured' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1537640538966-79f369143f8f?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'seasonal-fruits',
                'name' => 'Seedless Red Watermelon',
                'slug' => 'seedless-red-watermelon',
                'sku' => 'FM-SSN-002',
                'short_description' => 'Deep ruby, crisp seedless watermelon harvested for hot afternoons.',
                'description' => 'Naturally sweet, super hydrating seedless watermelon with thin rind and vibrant crunchy red heart.',
                'specifications' => ['Origin' => 'Indramayu, West Java', 'Taste Profile' => 'Crisp, refreshing, sweet', 'Storage' => 'Chill whole or sliced', 'Weight' => 'Approx. 3.5 kg per piece'],
                'price' => 39000,
                'unit' => ProductUnit::Piece,
                'unit_weight_grams' => 3500,
                'stock' => 22,
                'sold_count' => 195,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1589984662646-e7b2e4962f18?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'seasonal-fruits',
                'name' => 'Japanese Rock Melon',
                'slug' => 'japanese-rock-melon',
                'sku' => 'FM-SSN-003',
                'short_description' => 'Greenhouse-grown netted melon with aromatic, silky orange flesh.',
                'description' => 'Cultivated in controlled hydroponic greenhouses for consistent Brix sweetness and intoxicating honeyed aroma.',
                'specifications' => ['Origin' => 'Hydroponic Farm, Sleman', 'Taste Profile' => 'Intensely sweet, fragrant, silky', 'Storage' => 'Chill 3 hours before slicing', 'Weight' => 'Approx. 1.6 kg per piece'],
                'price' => 68000,
                'unit' => ProductUnit::Piece,
                'unit_weight_grams' => 1600,
                'stock' => 18,
                'sold_count' => 148,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1571575173700-afb9492e6a50?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            [
                'category' => 'seasonal-fruits',
                'name' => 'Sweet Butter Avocado Mentega',
                'slug' => 'sweet-butter-avocado-mentega',
                'sku' => 'FM-SSN-004',
                'short_description' => 'Thick, creamy yellow-green flesh with rich nutty butter finish.',
                'description' => 'Hand-picked Alpukat Mentega from highland growers—rich, non-watery, and naturally creamy for toast, smoothies, or Indonesian es alpukat.',
                'specifications' => ['Origin' => 'Wonosobo, Central Java', 'Taste Profile' => 'Rich, creamy, nutty', 'Storage' => 'Ripen at room temp 2–3 days', 'Average Size' => '3–4 fruits per kg'],
                'price' => 44000,
                'unit' => ProductUnit::Kg,
                'unit_weight_grams' => 1000,
                'stock' => 0,
                'sold_count' => 230,
                'is_featured' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?auto=format&fit=crop&w=900&q=80',
                ],
            ],
        ];

        foreach ($products as $item) {
            $categoryId = $categories[$item['category']] ?? null;
            if ($categoryId === null) {
                continue;
            }

            $images = $item['images'];
            unset($item['category'], $item['images']);

            $product = Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    ...$item,
                    'category_id' => $categoryId,
                    'seller_id' => $sellerId,
                    'low_stock_threshold' => 10,
                    'is_active' => true,
                ],
            );

            if ($product->images()->doesntExist()) {
                foreach ($images as $index => $url) {
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'image_path' => $url,
                        'alt_text' => $product->name,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }
        }
    }
}
