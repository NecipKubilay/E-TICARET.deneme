<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop',
                'description' => 'Yüksek performanslı dizüstü bilgisayar. Intel Core i7 işlemci, 16GB RAM, 512GB SSD.',
                'price' => 25999.99,
                'stock' => 15,
            ],
            [
                'name' => 'Akıllı Telefon',
                'description' => '6.5 inç AMOLED ekran, 128GB depolama, 48MP kamera.',
                'price' => 12999.99,
                'stock' => 30,
            ],
            [
                'name' => 'Kablosuz Kulaklık',
                'description' => 'Bluetooth 5.0, aktif gürültü önleme, 30 saat pil ömrü.',
                'price' => 899.99,
                'stock' => 50,
            ],
            [
                'name' => 'Akıllı Saat',
                'description' => 'Fitness takibi, kalp atış hızı monitörü, su geçirmez.',
                'price' => 1499.99,
                'stock' => 25,
            ],
            [
                'name' => 'Tablet',
                'description' => '10.5 inç ekran, 64GB depolama, kalem desteği.',
                'price' => 5999.99,
                'stock' => 20,
            ],
            [
                'name' => 'Klavye',
                'description' => 'Mekanik RGB klavye, programlanabilir tuşlar.',
                'price' => 799.99,
                'stock' => 40,
            ],
            [
                'name' => 'Mouse',
                'description' => 'Kablosuz gaming mouse, 16000 DPI, RGB aydınlatma.',
                'price' => 499.99,
                'stock' => 60,
            ],
            [
                'name' => 'Monitör',
                'description' => '27 inç 4K UHD, 144Hz, HDR desteği.',
                'price' => 8999.99,
                'stock' => 12,
            ],
            [
                'name' => 'Webcam',
                'description' => '1080p Full HD, otomatik odaklama, gürültü önleme mikrofon.',
                'price' => 699.99,
                'stock' => 35,
            ],
            [
                'name' => 'Harici Disk',
                'description' => '2TB USB 3.0, taşınabilir, şok korumalı.',
                'price' => 1299.99,
                'stock' => 45,
            ],
            [
                'name' => 'Power Bank',
                'description' => '20000mAh, hızlı şarj, çift USB çıkışı.',
                'price' => 299.99,
                'stock' => 80,
            ],
            [
                'name' => 'USB Bellek',
                'description' => '128GB USB 3.1, metal kasa, yüksek hız.',
                'price' => 199.99,
                'stock' => 100,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
