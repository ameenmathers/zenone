<?php

use App\Models\Product;
use App\Models\UsageRecord;
use App\Services\AnomalyDetectionService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = new AnomalyDetectionService();
});

it('detects usage spike anomaly', function () {
    $product = Product::factory()->create();

    foreach (range(1, 29) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 10,
        ]);
    }

    UsageRecord::factory()->create([
        'product_id' => $product->id,
        'date' => Carbon::now(),
        'quantity_used' => 100,
    ]);

    $anomalies = $this->service->detectAnomalies($product);

    expect($anomalies)->toHaveCount(1)
        ->and($anomalies->first()->type)->toBe('spike');
});

it('detects usage drop anomaly', function () {
    $product = Product::factory()->create();

    foreach (range(1, 29) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 50,
        ]);
    }

    UsageRecord::factory()->create([
        'product_id' => $product->id,
        'date' => Carbon::now(),
        'quantity_used' => 1,
    ]);

    $anomalies = $this->service->detectAnomalies($product);

    expect($anomalies)->toHaveCount(1)
        ->and($anomalies->first()->type)->toBe('drop');
});

it('returns empty collection when not enough data', function () {
    $product = Product::factory()->create();

    UsageRecord::factory()->count(3)->create([
        'product_id' => $product->id,
    ]);

    $anomalies = $this->service->detectAnomalies($product);

    expect($anomalies)->toBeEmpty();
});

it('stores detected anomalies', function () {
    $product = Product::factory()->create();

    foreach (range(1, 29) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 10,
        ]);
    }

    UsageRecord::factory()->create([
        'product_id' => $product->id,
        'date' => Carbon::now(),
        'quantity_used' => 100,
    ]);

    $this->service->detectAndStoreAnomalies($product);

    expect($product->anomalies()->count())->toBe(1);
});

it('calculates anomaly statistics', function () {
    $stats = $this->service->getAnomalyStatistics();

    expect($stats)
        ->toHaveKey('total_anomalies')
        ->toHaveKey('unacknowledged')
        ->toHaveKey('spikes')
        ->toHaveKey('drops');
});
