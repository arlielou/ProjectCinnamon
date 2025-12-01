<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoffeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coffees = [
            [
            'name' => 'Espresso',
            'description' => 'Strong and bold coffee shot',
            'price' => 25000,
            'category_id' => 1 // Hot Coffee    
            ],
            [
            'name' => 'Cappuccino',
            'description' => 'Espresso with steamed milk and foam',
            'price' => 35000,
            'category_id' => 1 // Hot Coffee
            ],
            [
            'name' => 'Caffè Latte',
            'description' => 'Smooth espresso with steamed milk',
            'price' => 33000,
            'category_id' => 1 // Hot Coffee
            ],
            [
            'name' => 'Iced Latte',
            'description' => 'Smooth espresso with cold milk and ice',
            'price' => 32000,
            'category_id' => 2 // Iced Coffee
            ],
            [
            'name' => 'Iced Americano',
            'description' => 'Bold espresso with cold water and ice',
            'price' => 28000,
            'category_id' => 2 // Iced Coffee
            ],
            ['name' => 'Affogato',
            'description' => 'Espresso poured over vanilla ice cream',
            'price' => 42000,
            'category_id' => 3 // Specialty
            ],
            [
            'name' => 'Vietnamese Coffee',
            'description' => 'Strong coffee with condensed milk',
            'price' => 38000,
            'category_id' => 3 // Specialty
            ]
        ];

        foreach ($coffees as $coffee) {
            \App\Models\Coffee::create($coffee);
        }
    }
}
