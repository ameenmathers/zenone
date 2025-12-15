<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $categories = ['PPE', 'Disposables', 'Instruments', 'Anesthetics', 'Restorative', 'Hygiene'];

        return [
            'sku' => strtoupper($this->faker->unique()->bothify('??-###')),
            'name' => $this->faker->words(3, true),
            'category' => $this->faker->randomElement($categories),
            'current_stock' => $this->faker->numberBetween(10, 500),
            'minimum_stock' => $this->faker->numberBetween(5, 50),
            'unit_cost' => $this->faker->randomFloat(2, 1, 100),
            'lead_time_days' => $this->faker->randomElement([3, 5, 7, 10, 14]),
        ];
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_stock' => $this->faker->numberBetween(1, $attributes['minimum_stock']),
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_stock' => 0,
        ]);
    }
}
