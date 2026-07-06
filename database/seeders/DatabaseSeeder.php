<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => $password,
            'role' => 'administrator',
            'status' => 'active',
        ]);

        User::factory()->create([
            'name' => 'Pegawai',
            'email' => 'pegawai@example.com',
            'password' => $password,
            'role' => 'pegawai',
            'status' => 'active',
        ]);

        User::factory()->create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'password' => $password,
            'role' => 'customer',
            'status' => 'active',
        ]);

        $electronics = Category::query()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Produk elektronik dan aksesoris kantor.',
        ]);

        $stationery = Category::query()->create([
            'name' => 'Alat Tulis',
            'slug' => 'alat-tulis',
            'description' => 'Kebutuhan alat tulis dan administrasi.',
        ]);

        Item::query()->create([
            'category_id' => $electronics->id,
            'sku' => 'KB-001',
            'name' => 'Keyboard Wireless',
            'description' => 'Keyboard nirkabel untuk operasional kantor.',
            'sale_price' => 150000,
            'purchase_price' => 100000,
            'stock_quantity' => 25,
            'status' => 'active',
        ]);

        Item::query()->create([
            'category_id' => $electronics->id,
            'sku' => 'MS-001',
            'name' => 'Mouse Optical',
            'description' => 'Mouse optical USB.',
            'sale_price' => 75000,
            'purchase_price' => 45000,
            'stock_quantity' => 40,
            'status' => 'active',
        ]);

        Item::query()->create([
            'category_id' => $stationery->id,
            'sku' => 'PN-001',
            'name' => 'Pulpen Gel',
            'description' => 'Pulpen gel hitam untuk administrasi.',
            'sale_price' => 8000,
            'purchase_price' => 4000,
            'stock_quantity' => 100,
            'status' => 'active',
        ]);
    }
}
