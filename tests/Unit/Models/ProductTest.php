<?php

use App\Models\Product;
use App\Models\UsageRecord;
use Carbon\Carbon;

it('identifies low stock products', function () {
    $product = Product::factory()->create([
        'current_stock' => 5,
        'minimum_stock' => 10,
    ]);

    expect($product->isLowStock())->toBeTrue();
});

it('identifies products with adequate stock', function () {
    $product = Product::factory()->create([
        'current_stock' => 100,
        'minimum_stock' => 10,
    ]);

    expect($product->isLowStock())->toBeFalse();
});

it('calculates daily average usage', function () {
    $product = Product::factory()->create();

    foreach (range(1, 10) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 10,
        ]);
    }

    $average = $product->getDailyAverageUsage(30);

    expect($average)->toBe(10.0);
});

it('predicts stock out date based on usage', function () {
    $product = Product::factory()->create([
        'current_stock' => 100,
    ]);

    foreach (range(1, 10) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 10,
        ]);
    }

    $stockOutDate = $product->predictStockOutDate();
    $daysUntilStockout = $product->getDaysUntilStockout();

    expect($stockOutDate)->toBeInstanceOf(Carbon::class)
        ->and($daysUntilStockout)->toBeGreaterThanOrEqual(9)
        ->and($daysUntilStockout)->toBeLessThanOrEqual(10);
});

it('returns null stock out date when no usage', function () {
    $product = Product::factory()->create([
        'current_stock' => 100,
    ]);

    expect($product->predictStockOutDate())->toBeNull();
});

it('calculates recommended reorder quantity', function () {
    $product = Product::factory()->create([
        'current_stock' => 50,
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

    $reorderQty = $product->calculateReorderQuantity(30);

    expect($reorderQty)->toBeGreaterThan(0);
});

it('has usage records relationship', function () {
    $product = Product::factory()->create();
    UsageRecord::factory()->count(5)->create(['product_id' => $product->id]);

    expect($product->usageRecords)->toHaveCount(5);
});

it('scopes low stock products', function () {
    Product::factory()->count(3)->create(['current_stock' => 5, 'minimum_stock' => 10]);
    Product::factory()->count(2)->create(['current_stock' => 100, 'minimum_stock' => 10]);

    expect(Product::lowStock()->count())->toBe(3);
});
