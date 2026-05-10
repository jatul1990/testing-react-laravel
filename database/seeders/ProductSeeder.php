<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create(
            [
                "img" => "/images/watch.jpg",
                "brand" => "Fastrack",
                "title" => "Fastrack analog watch",
                "rating" => "4.5",
                "reviews" => 12,
                "sellPrice" => "2499.00",
                "orders" => "18",
                "mrp" => "2999",
                "discount" => 17,
                "category" => "accessories",
            ],
        );

        Product::create(
            [
                "img" => "/images/headphones.jpg",
                "brand" => "Boat",
                "title" => "Boat wireless headphones",
                "rating" => "4.8",
                "reviews" => 25,
                "sellPrice" => "1999.00",
                "orders" => "40",
                "mrp" => "2499",
                "discount" => 20,
                "category" => "electronics",
            ],
        );
    }
}
