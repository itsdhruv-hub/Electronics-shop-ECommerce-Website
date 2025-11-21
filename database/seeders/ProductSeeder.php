<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = \App\Models\Category::pluck('name', 'id')->toArray();

        $products = [
            [
                'name' => 'Universal LED TV Remote',
                'price' => 399,
                'category_id' => array_search('New Remote', $categories),
                'image' => 'https://placehold.co/400x300/1E40AF/FFFFFF?text=Universal+Remote'
            ],
            [
                'name' => 'Second Hand 32\' LED TV (Certified)',
                'price' => 8500,
                'category_id' => array_search('Second Hand TV', $categories),
                'image' => 'https://placehold.co/400x300/FBBF24/102A43?text=Refurbished+32+LED'
            ],
            [
                'name' => 'High Power AC Remote',
                'price' => 549,
                'category_id' => array_search('New Remote', $categories),
                'image' => 'https://placehold.co/400x300/102A43/FFFFFF?text=Air+Conditioner+Remote'
            ],
            [
                'name' => 'Second Hand 40\' LED TV (Certified)',
                'price' => 12500,
                'category_id' => array_search('Second Hand TV', $categories),
                'image' => 'https://placehold.co/400x300/1E40AF/FFFFFF?text=Refurbished+40+LED'
            ],
            [
                'name' => 'LED Ceiling Light Bulb',
                'price' => 299,
                'category_id' => array_search('Lights', $categories),
                'image' => 'https://placehold.co/400x300/FBBF24/102A43?text=Bright+LED+Light'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
