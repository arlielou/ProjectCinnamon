<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
            'name' => 'Hot Coffee',
            'description' => 'Traditional hot brewed coffee'
            ],
            [
            'name' => 'Iced Coffee',
            'description' => 'Refreshing cold coffee beverages'
            ],
            [
            'name' => 'Specialty',
            'description' => 'Unique and premium coffee blends'
            ]
        ];
        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
