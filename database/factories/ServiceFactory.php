<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true); // اسم خدمة من 3 كلمات

        return [
            // اسحب يوزر عشوائي، واسحب قسم عشوائي
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'category_id' => Category::inRandomOrder()->first()->id,

            'name' => $name,
            'slug' => Str::slug($name, '-'),
            'description' => fake()->realText(), // نص وهمي طويل
            'price' => fake()->randomFloat(2, 100, 2000), // سعر بين 100 و 2000 دينار
            'images' => json_encode(['default_service.png']), // صورة افتراضية
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'location' => fake()->address(),
            'capacity' => fake()->numberBetween(50, 600), // السعة بين 50 و 600 شخص
            'features' => json_encode(['WiFi', 'Parking', 'Air Conditioning']),
        ];
    }
}
