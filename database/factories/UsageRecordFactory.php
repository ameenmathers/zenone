<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\UsageRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class UsageRecordFactory extends Factory
{
    protected $model = UsageRecord::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'quantity_used' => $this->faker->numberBetween(1, 20),
        ];
    }

    public function forProduct(Product $product): static
    {
        return $this->state(fn (array $attributes) => [
            'product_id' => $product->id,
        ]);
    }

    public function highUsage(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity_used' => $this->faker->numberBetween(50, 100),
        ]);
    }
}
