<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Koleksi URL Gambar berdasarkan Kategori (Mix Unsplash)
        $apparel_images = [
            'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?q=80&w=600&auto=format&fit=crop', // Hoodie Hitam
            'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=600&auto=format&fit=crop', // Kaos Gantung
            'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=600&auto=format&fit=crop', // Kaos Polos
            'https://images.unsplash.com/photo-1503341455253-b2e72333dbdb?q=80&w=600&auto=format&fit=crop', // Model Streetwear
            'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?q=80&w=600&auto=format&fit=crop', // Kaos Hitam Folded
        ];

        $bag_images = [
            'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=600&auto=format&fit=crop', // Backpack Hitam
            'https://images.unsplash.com/photo-1547949003-9792a18a2601?q=80&w=600&auto=format&fit=crop', // Totebag
            'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=600&auto=format&fit=crop', // Travel Bag Dark
            'https://images.unsplash.com/photo-1622560480605-d83c85265c33?q=80&w=600&auto=format&fit=crop', // Waistbag
        ];

        $footwear_images = [
            'https://images.unsplash.com/photo-1549298916-b41d501d3772?q=80&w=600&auto=format&fit=crop', // Sepatu Lari
            'https://images.unsplash.com/photo-1603808033192-082d6919d3e1?q=80&w=600&auto=format&fit=crop', // Sneakers Dark
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=600&auto=format&fit=crop', // Sneakers Red/Black
            'https://images.unsplash.com/photo-1607522370275-f14206abe5d3?q=80&w=600&auto=format&fit=crop', // Boots
        ];

        // 2. Ambil Semua Produk dari Database
        $products = Product::all();

        // 3. Loop setiap produk dan beri gambar sesuai kategori
        foreach ($products as $product) {
            $url = null;

            // Pilih gambar acak berdasarkan kategori produk
            if ($product->category == 'apparel') {
                $url = $apparel_images[array_rand($apparel_images)];
            } elseif ($product->category == 'bag') {
                $url = $bag_images[array_rand($bag_images)];
            } elseif ($product->category == 'footwear') {
                $url = $footwear_images[array_rand($footwear_images)];
            } else {
                // Fallback jika kategori tidak dikenal, pakai gambar apparel
                $url = $apparel_images[0];
            }

            // Update produk tersebut
            $product->update(['image' => $url]);
            
            $this->command->info("Updated Image: " . $product->name . " [" . $product->category . "]");
        }
    }
}
