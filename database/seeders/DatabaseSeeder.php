<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with dummy seller/admin accounts, buyers, categories, and fruits.
     */
    public function run(): void
    {
        // Admin / Seller Accounts
        $admins = [
            [
                'name' => 'FreshMart Admin',
                'email' => 'admin@freshmart.test',
                'phone' => '081200000001',
            ],
            [
                'name' => 'Raka Pratama (Seller)',
                'email' => 'seller@freshmart.test',
                'phone' => '081200000002',
            ],
        ];

        foreach ($admins as $adminData) {
            User::query()->updateOrCreate(
                ['email' => $adminData['email']],
                [
                    ...$adminData,
                    'role' => UserRole::Admin,
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => 'password',
                ],
            );
        }

        // Buyer / Customer Accounts with Default Shipping Addresses
        $buyers = [
            ['name' => 'Siti Rahma', 'email' => 'buyer@freshmart.test', 'phone' => '081234567890', 'address' => 'Jl. Kemang Raya No. 45, Mampang Prapatan', 'city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'postal' => '12730'],
            ['name' => 'Budi Santoso', 'email' => 'customer@freshmart.test', 'phone' => '081345678901', 'address' => 'Jl. Dago Pakar Barat No. 18', 'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal' => '40198'],
            ['name' => 'Ayu Pratama', 'email' => 'ayu@freshmart.test', 'phone' => '081567890123', 'address' => 'Jl. Dharmawangsa IV No. 12', 'city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'postal' => '12160'],
            ['name' => 'Nadia Kusuma', 'email' => 'nadia@freshmart.test', 'phone' => '081678901234', 'address' => 'Jl. Raya Darmo Permai No. 77', 'city' => 'Surabaya', 'province' => 'Jawa Timur', 'postal' => '60226'],
            ['name' => 'Dimas Wijaya', 'email' => 'dimas@freshmart.test', 'phone' => '081789012345', 'address' => 'Jl. Kaliurang KM 7 No. 22', 'city' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'postal' => '55281'],
            ['name' => 'Putri Maharani', 'email' => 'putri@freshmart.test', 'phone' => '081890123456', 'address' => 'Jl. Pandanaran No. 54', 'city' => 'Semarang', 'province' => 'Jawa Tengah', 'postal' => '50134'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@freshmart.test', 'phone' => '081901234567', 'address' => 'Jl. Pajajaran Indah No. 9', 'city' => 'Bogor', 'province' => 'Jawa Barat', 'postal' => '16143'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@freshmart.test', 'phone' => '082112345678', 'address' => 'Jl. Bintaro Utama Sektor 7 No. 31', 'city' => 'Tangerang Selatan', 'province' => 'Banten', 'postal' => '15224'],
            ['name' => 'Arif Hidayat', 'email' => 'arif@freshmart.test', 'phone' => '082223456789', 'address' => 'Jl. Soekarno Hatta No. 105', 'city' => 'Malang', 'province' => 'Jawa Timur', 'postal' => '65141'],
            ['name' => 'Maya Kartika', 'email' => 'maya@freshmart.test', 'phone' => '082334567890', 'address' => 'Jl. Teuku Umar No. 88', 'city' => 'Denpasar', 'province' => 'Bali', 'postal' => '80113'],
        ];

        foreach ($buyers as $buyerData) {
            $user = User::query()->updateOrCreate(
                ['email' => $buyerData['email']],
                [
                    'name' => $buyerData['name'],
                    'phone' => $buyerData['phone'],
                    'role' => UserRole::Customer,
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => 'password',
                ],
            );

            if ($user->addresses()->doesntExist()) {
                UserAddress::query()->create([
                    'user_id' => $user->id,
                    'label' => 'Home',
                    'recipient_name' => $user->name,
                    'phone' => $buyerData['phone'],
                    'address_line' => $buyerData['address'],
                    'city' => $buyerData['city'],
                    'province' => $buyerData['province'],
                    'postal_code' => $buyerData['postal'],
                    'is_default' => true,
                ]);
            }
        }

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            // ReviewSeeder::class,
            ReviewTestSeeder::class,
            ZmBuahReviewSeeder::class,
        ]);
    }
}
