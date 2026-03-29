<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Hp::create([
            'type' => 'android',
            'brand' => 'Samsung',
            'model' => 'Galaxy S23',
            'price_per_day' => 50000,
            'description' => 'HP flagship Samsung dengan kamera excellent.',
        ]);

        \App\Models\Hp::create([
            'type' => 'android',
            'brand' => 'Xiaomi',
            'model' => 'Redmi Note 12',
            'price_per_day' => 30000,
            'description' => 'HP budget dengan performa tinggi.',
        ]);

        \App\Models\Hp::create([
            'type' => 'iphone',
            'brand' => 'Apple',
            'model' => 'iPhone 14',
            'price_per_day' => 100000,
            'description' => 'HP premium Apple dengan fitur terbaru.',
        ]);
    }
}
