<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'iPhone 15',
                'description' => 'Smartphone terbaru dari Apple dengan teknologi canggih.',
                'price' => 15000000,
                'category_id' => 1, // Electronics
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adidas Running Shoes',
                'description' => 'Sepatu olahraga ringan dan nyaman untuk lari.',
                'price' => 1200000,
                'category_id' => 5, // Sports
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Atomic Habits',
                'description' => 'Buku best seller tentang perubahan kebiasaan kecil.',
                'price' => 150000,
                'category_id' => 3, // Books
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'T-shirt Oversize',
                'description' => 'Kaos fashion dengan desain casual.',
                'price' => 200000,
                'category_id' => 2, // Fashion
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Blender Philips',
                'description' => 'Blender multifungsi untuk dapur rumah.',
                'price' => 750000,
                'category_id' => 4, // Home & Living
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
