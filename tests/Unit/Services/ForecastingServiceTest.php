<?php

use App\Models\Product;
use App\Models\UsageRecord;
use App\Services\ForecastingService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = new ForecastingService();
});

it('generates forecast for product with usage history', function () {
    $product = Product::factory()->create([
        'current_stock' => 100,
        'minimum_stock' => 10,
        'lead_time_days' => 7,
    ]);

    foreach (range(1, 30) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 5,
        ]);
    }

    $forecast = $this->service->generateForecast($product);

    expect($forecast->productId)->toBe($product->id)
        ->and($forecast->dailyAverageUsage)->toBe(5.0)
        ->and($forecast->recommendedQuantity)->toBeGreaterThan(0);
});

it('calculates days until stockout correctly', function () {
    $product = Product::factory()->create([
        'current_stock' => 100,
        'lead_time_days' => 7,
    ]);

    foreach (range(1, 30) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 10,
        ]);
    }

    $forecast = $this->service->generateForecast($product);

    expect($forecast->daysUntilStockout)->toBeGreaterThanOrEqual(9)
        ->and($forecast->daysUntilStockout)->toBeLessThanOrEqual(10);
});

it('determines urgency based on days until stockout', function () {
    $product = Product::factory()->create([
        'current_stock' => 35,
        'lead_time_days' => 7,
    ]);

    foreach (range(1, 30) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 5,
        ]);
    }

    $forecast = $this->service->generateForecast($product);

    expect($forecast->urgency)->toBe('critical');
});

it('stores forecast in database', function () {
    $product = Product::factory()->create();

    foreach (range(1, 10) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 3,
        ]);
    }

    $this->service->generateAndStoreForecast($product);

    expect($product->forecasts()->count())->toBe(1);
});

it('calculates dashboard metrics', function () {
    Product::factory()->count(5)->create();

    $metrics = $this->service->getDashboardMetrics();

    expect($metrics)
        ->toHaveKey('total_products')
        ->toHaveKey('low_stock_products')
        ->toHaveKey('critical_items')
        ->toHaveKey('total_potential_savings');
});
