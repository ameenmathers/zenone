<?php

namespace Database\Factories;

use App\Models\CsvImport;
use Illuminate\Database\Eloquent\Factories\Factory;

class CsvImportFactory extends Factory
{
    protected $model = CsvImport::class;

    public function definition(): array
    {
        return [
            'filename' => $this->faker->word() . '.csv',
            'records_imported' => $this->faker->numberBetween(10, 500),
            'records_failed' => $this->faker->numberBetween(0, 5),
            'status' => 'completed',
            'error_message' => null,
        ];
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'error_message' => 'Import failed due to invalid data format',
            'records_imported' => 0,
        ]);
    }
}
