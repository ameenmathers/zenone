<?php

namespace Database\Factories;

use App\Models\Anomaly;
use App\Models\Product;
use App\Models\UsageRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnomalyFactory extends Factory
{
    protected $model = Anomaly::class;

    public function definition(): array
    {
        $expectedUsage = $this->faker->numberBetween(10, 30);
        $isSpike = $this->faker->boolean();
        $actualUsage = $isSpike
            ? $expectedUsage * $this->faker->randomFloat(1, 1.5, 3)
            : $expectedUsage * $this->faker->randomFloat(1, 0.1, 0.5);

        return [
            'product_id' => Product::factory(),
            'usage_record_id' => UsageRecord::factory(),
            'detected_date' => $this->faker->dateTimeBetween('-7 days', 'now'),
            'expected_usage' => $expectedUsage,
            'actual_usage' => (int) $actualUsage,
            'deviation_percentage' => (($actualUsage - $expectedUsage) / $expectedUsage) * 100,
            'type' => $isSpike ? 'spike' : 'drop',
            'acknowledged' => $this->faker->boolean(30),
        ];
    }

    public function spike(): static
    {
        return $this->state(function (array $attributes) {
            $expected = $attributes['expected_usage'];
            $actual = $expected * $this->faker->randomFloat(1, 2, 3);

            return [
                'actual_usage' => (int) $actual,
                'deviation_percentage' => (($actual - $expected) / $expected) * 100,
                'type' => 'spike',
            ];
        });
    }

    public function unacknowledged(): static
    {
        return $this->state(fn (array $attributes) => [
            'acknowledged' => false,
        ]);
    }
}
