<?php

namespace Database\Factories;

use App\Models\Forecast;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ForecastFactory extends Factory
{
    protected $model = Forecast::class;

    public function definition(): array
    {
        $daysUntilStockout = $this->faker->numberBetween(1, 60);

        return [
            'product_id' => Product::factory(),
            'stock_out_date' => now()->addDays($daysUntilStockout),
            'recommended_quantity' => $this->faker->numberBetween(50, 200),
            'potential_savings' => $this->faker->randomFloat(2, 0, 500),
            'daily_average_usage' => $this->faker->randomFloat(2, 1, 20),
            'days_until_stockout' => $daysUntilStockout,
            'urgency' => $this->faker->randomElement(['low', 'medium', 'high', 'critical']),
        ];
    }

    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'urgency' => 'critical',
            'days_until_stockout' => $this->faker->numberBetween(1, 5),
        ]);
    }

    public function forProduct(Product $product): static
    {
        return $this->state(fn (array $attributes) => [
            'product_id' => $product->id,
        ]);
    }
}
