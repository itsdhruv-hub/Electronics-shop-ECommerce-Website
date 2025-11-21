<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'New Remote',
                'description' => 'New remote controls for various devices'
            ],
            [
                'name' => 'Second Hand TV',
                'description' => 'Certified second-hand LED TVs'
            ],
            [
                'name' => 'Lights',
                'description' => 'LED lighting products'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
