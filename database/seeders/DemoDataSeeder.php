<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\UsageRecord;
use App\Services\AnomalyDetectionService;
use App\Services\ForecastingService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $products = $this->createProducts();

        foreach ($products as $product) {
            $this->createUsageRecords($product);
        }

        $forecastingService = app(ForecastingService::class);
        $forecastingService->generateAllForecasts();

        $anomalyService = app(AnomalyDetectionService::class);
        $anomalyService->detectAllAnomalies();
    }

    protected function createProducts(): array
    {
        $productsData = [
            [
                'sku' => 'DG-001',
                'name' => 'Nitrile Exam Gloves (Box)',
                'category' => 'PPE',
                'current_stock' => 120,
                'minimum_stock' => 50,
                'unit_cost' => 12.99,
                'lead_time_days' => 7,
            ],
            [
                'sku' => 'DM-002',
                'name' => 'Disposable Face Masks (50pk)',
                'category' => 'PPE',
                'current_stock' => 85,
                'minimum_stock' => 30,
                'unit_cost' => 8.99,
                'lead_time_days' => 5,
            ],
            [
                'sku' => 'SY-003',
                'name' => 'Dental Syringes (100pk)',
                'category' => 'Disposables',
                'current_stock' => 45,
                'minimum_stock' => 20,
                'unit_cost' => 24.99,
                'lead_time_days' => 7,
            ],
            [
                'sku' => 'CB-004',
                'name' => 'Composite Bonding Kit',
                'category' => 'Restorative',
                'current_stock' => 12,
                'minimum_stock' => 5,
                'unit_cost' => 89.99,
                'lead_time_days' => 10,
            ],
            [
                'sku' => 'AN-005',
                'name' => 'Lidocaine Cartridges (50pk)',
                'category' => 'Anesthetics',
                'current_stock' => 25,
                'minimum_stock' => 15,
                'unit_cost' => 45.99,
                'lead_time_days' => 5,
            ],
            [
                'sku' => 'PC-006',
                'name' => 'Prophy Cups (500pk)',
                'category' => 'Hygiene',
                'current_stock' => 180,
                'minimum_stock' => 25,
                'unit_cost' => 34.99,
                'lead_time_days' => 7,
            ],
            [
                'sku' => 'BW-007',
                'name' => 'Bite Wings (100pk)',
                'category' => 'Imaging',
                'current_stock' => 35,
                'minimum_stock' => 10,
                'unit_cost' => 18.99,
                'lead_time_days' => 5,
            ],
            [
                'sku' => 'SS-008',
                'name' => 'Stainless Steel Burs Set',
                'category' => 'Instruments',
                'current_stock' => 8,
                'minimum_stock' => 3,
                'unit_cost' => 156.99,
                'lead_time_days' => 14,
            ],
        ];

        return array_map(
            fn ($data) => Product::create($data),
            $productsData
        );
    }

    protected function createUsageRecords(Product $product): void
    {
        $baseUsage = match ($product->sku) {
            'DG-001' => 48,
            'DM-002' => 26,
            'SY-003' => 16,
            'CB-004' => 7,
            'AN-005' => 36,
            'PC-006' => 44,
            'BW-007' => 24,
            'SS-008' => 5,
            default => 10,
        };

        for ($day = 30; $day >= 1; $day--) {
            $variation = rand(-20, 20) / 100;
            $quantity = max(1, (int) round($baseUsage * (1 + $variation)));

            if ($day === 15 && in_array($product->sku, ['DG-001', 'SY-003'])) {
                $quantity = (int) ($baseUsage * 2.5);
            }

            if ($day === 10 && $product->sku === 'AN-005') {
                $quantity = (int) ($baseUsage * 0.2);
            }

            UsageRecord::create([
                'product_id' => $product->id,
                'date' => Carbon::now()->subDays($day),
                'quantity_used' => $quantity,
            ]);
        }
    }
}
