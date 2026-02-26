<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $products = [
            // Electronics
            ['name' => 'iPhone 15 Pro', 'price' => 999.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Samsung Galaxy S24 Ultra', 'price' => 1299.99, 'category' => 'Electronics', 'available' => true],
            ['name' => 'MacBook Pro 14" M3', 'price' => 1599.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Sony WH-1000XM5 Headphones', 'price' => 348.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'iPad Air M2', 'price' => 599.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Nintendo Switch OLED', 'price' => 349.99, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Dell XPS 13 Laptop', 'price' => 999.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Kindle Paperwhite', 'price' => 149.99, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Apple Watch Series 9', 'price' => 399.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Logitech MX Master 3S', 'price' => 99.00, 'category' => 'Electronics', 'available' => true],

            // Home & Kitchen
            ['name' => 'Instant Pot Duo 7-in-1', 'price' => 79.95, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Dyson V15 Detect Vacuum', 'price' => 749.99, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'KitchenAid Artisan Stand Mixer', 'price' => 449.99, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Nespresso Vertuo Next', 'price' => 179.00, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Philips Air Fryer XXL', 'price' => 249.95, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Ring Video Doorbell Pro 2', 'price' => 249.99, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Nest Learning Thermostat', 'price' => 249.00, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'iRobot Roomba j7+', 'price' => 799.00, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Keurig K-Elite Coffee Maker', 'price' => 189.99, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Le Creuset Dutch Oven', 'price' => 419.95, 'category' => 'Home & Kitchen', 'available' => true],

            // Books & Entertainment
            ['name' => 'The Great Gatsby', 'price' => 15.00, 'category' => 'Books', 'available' => true],
            ['name' => 'Atomic Habits', 'price' => 16.20, 'category' => 'Books', 'available' => true],
            ['name' => 'Project Hail Mary', 'price' => 18.99, 'category' => 'Books', 'available' => true],
            ['name' => 'The Creative Act', 'price' => 21.00, 'category' => 'Books', 'available' => true],
            ['name' => 'Catan Board Game', 'price' => 44.00, 'category' => 'Entertainment', 'available' => true],
            ['name' => 'LEGO Star Wars Millennium Falcon', 'price' => 169.99, 'category' => 'Entertainment', 'available' => true],
            ['name' => 'Dungeons & Dragons Player\'s Handbook', 'price' => 45.00, 'category' => 'Books', 'available' => true],
            ['name' => 'Sony PlayStation 5 Console', 'price' => 499.99, 'category' => 'Entertainment', 'available' => true],
            ['name' => 'Xbox Series X', 'price' => 499.00, 'category' => 'Entertainment', 'available' => true],
            ['name' => 'Vinyl Record Player', 'price' => 129.99, 'category' => 'Entertainment', 'available' => true],

            // Clothing & Sports
            ['name' => 'Nike Air Max 270', 'price' => 160.00, 'category' => 'Clothing', 'available' => true],
            ['name' => 'Levi\'s 501 Original Jeans', 'price' => 79.50, 'category' => 'Clothing', 'available' => true],
            ['name' => 'Patagonia Better Sweater', 'price' => 139.00, 'category' => 'Clothing', 'available' => true],
            ['name' => 'Adidas Ultraboost Light', 'price' => 190.00, 'category' => 'Clothing', 'available' => true],
            ['name' => 'North Face Resolve Jacket', 'price' => 99.00, 'category' => 'Clothing', 'available' => true],
            ['name' => 'Yoga Mat Pro', 'price' => 120.00, 'category' => 'Sports', 'available' => true],
            ['name' => 'Wilson Evolution Basketball', 'price' => 79.95, 'category' => 'Sports', 'available' => true],
            ['name' => 'Hydro Flask 32oz Bottle', 'price' => 44.95, 'category' => 'Sports', 'available' => true],
            ['name' => 'Garmin Forerunner 255', 'price' => 349.99, 'category' => 'Sports', 'available' => true],
            ['name' => 'Fitbit Charge 6', 'price' => 159.95, 'category' => 'Sports', 'available' => true],

            // Miscellaneous
            ['name' => 'Anker PowerCore 26800', 'price' => 65.99, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Tile Pro (2022) 2-pack', 'price' => 47.99, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Stanley Quencher H2.0', 'price' => 45.00, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Yeti Tundra 45 Cooler', 'price' => 325.00, 'category' => 'Sports', 'available' => true],
            ['name' => 'Ember Mug 2', 'price' => 129.95, 'category' => 'Home & Kitchen', 'available' => true],
            ['name' => 'Moleskine Classic Notebook', 'price' => 22.95, 'category' => 'Office', 'available' => true],
            ['name' => 'Fossil Gen 6 Smartwatch', 'price' => 229.00, 'category' => 'Electronics', 'available' => true],
            ['name' => 'Ray-Ban Classic Wayfarer', 'price' => 171.00, 'category' => 'Clothing', 'available' => true],
            ['name' => 'Herschel Little America Backpack', 'price' => 110.00, 'category' => 'Clothing', 'available' => true],
            ['name' => 'Fujifilm Instax Mini 12', 'price' => 79.95, 'category' => 'Electronics', 'available' => true],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
