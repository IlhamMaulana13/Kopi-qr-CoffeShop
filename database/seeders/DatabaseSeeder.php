<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Table;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Data Meja (M01 - M08)
        for ($i = 1; $i <= 8; $i++) {
            $tableNumber = 'M' . str_pad($i, 2, '0', STR_PAD_LEFT);

            Table::updateOrCreate(
                ['table_number' => $tableNumber],
                [
                    'qr_code_path' => null, // Nanti diisi otomatis oleh QR generator
                    'status' => 'available',
                ]
            );
        }

        // 2. Seed Data Kategori
        $categories = ['Kopi', 'Non-Kopi', 'Pastry & Snack'];
        $categoryModels = [];

        foreach ($categories as $categoryName) {
            $categoryModels[$categoryName] = Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );
        }

        // 3. Seed Data Menu (Products)
        $products = [
            // Kategori: Kopi
            [
                'category' => 'Kopi',
                'name' => 'Kopi Susu Gula Aren',
                'description' => 'Espresso double shot dengan susu segar dan gula aren organik khas lokal.',
                'price' => 22000,
                'image_url' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Iced Americano',
                'description' => 'Espresso murni yang diseduh dengan air dingin dan es batu. Segar dan ringan.',
                'price' => 18000,
                'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Cafe Latte',
                'description' => 'Perpaduan seimbang antara espresso dan steamed milk yang lembut.',
                'price' => 25000,
                'image_url' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Kopi',
                'name' => 'Caramel Macchiato',
                'description' => 'Espresso dengan sirup vanila, susu creamy, dan topping saus karamel.',
                'price' => 28000,
                'image_url' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=500&q=80',
                'is_available' => true,
            ],

            // Kategori: Non-Kopi
            [
                'category' => 'Non-Kopi',
                'name' => 'Matcha Latte',
                'description' => 'Bubuk matcha Jepang premium dipadukan dengan susu segar yang creamy.',
                'price' => 26000,
                'image_url' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Non-Kopi',
                'name' => 'Signature Chocolate',
                'description' => 'Cokelat hitam Belgia yang kaya rasa, cocok disajikan panas atau dingin.',
                'price' => 24000,
                'image_url' => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Non-Kopi',
                'name' => 'Lychee Iced Tea',
                'description' => 'Teh hitam aromatik dengan sirup leci dan buah leci asli.',
                'price' => 20000,
                'image_url' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500&q=80',
                'is_available' => true,
            ],

            // Kategori: Pastry & Snack
            [
                'category' => 'Pastry & Snack',
                'name' => 'Butter Croissant',
                'description' => 'Croissant renyah di luar dan lembut berlapis di dalam dengan aroma butter.',
                'price' => 20000,
                'image_url' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Pastry & Snack',
                'name' => 'Pain au Chocolat',
                'description' => 'Pastry Prancis berlapis dengan isian batang cokelat hitam lumer.',
                'price' => 22000,
                'image_url' => 'https://images.unsplash.com/photo-1608198093002-ad4e005484ec?w=500&q=80',
                'is_available' => true,
            ],
            [
                'category' => 'Pastry & Snack',
                'name' => 'French Fries Truffle',
                'description' => 'Kentang goreng renyah dengan taburan keju parmesan dan minyak truffle.',
                'price' => 25000,
                'image_url' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=500&q=80',
                'is_available' => false, // Contoh menu yang sedang habis untuk testing UI
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categoryModels[$item['category']]->id,
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image_url' => $item['image_url'],
                    'is_available' => $item['is_available'],
                ]
            );
        }
    }
}