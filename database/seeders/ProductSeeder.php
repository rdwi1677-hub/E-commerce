<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Kaos Polos Putih',
                'description' => 'Kaos polos bahan katun combed 30s',
                'price' => 75000,
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kaos Polos Hitam',
                'description' => 'Kaos polos bahan katun combed 30s warna hitam',
                'price' => 75000,
                'stock' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
