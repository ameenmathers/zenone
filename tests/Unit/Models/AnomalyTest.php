<?php

use App\Models\Anomaly;
use App\Models\Product;
use App\Models\UsageRecord;

it('can be acknowledged', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    $anomaly = Anomaly::factory()->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'acknowledged' => false,
    ]);

    $anomaly->acknowledge();

    expect($anomaly->fresh()->acknowledged)->toBeTrue();
});

it('identifies spike type', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    $anomaly = Anomaly::factory()->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'type' => 'spike',
    ]);

    expect($anomaly->isSpike())->toBeTrue();
});

it('scopes unacknowledged anomalies', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    Anomaly::factory()->count(3)->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'acknowledged' => false,
    ]);

    Anomaly::factory()->count(2)->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'acknowledged' => true,
    ]);

    expect(Anomaly::unacknowledged()->count())->toBe(3);
});

it('scopes spike anomalies', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    Anomaly::factory()->count(3)->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'type' => 'spike',
    ]);

    Anomaly::factory()->count(2)->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'type' => 'drop',
    ]);

    expect(Anomaly::spikes()->count())->toBe(3)
        ->and(Anomaly::drops()->count())->toBe(2);
});

it('belongs to product', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    $anomaly = Anomaly::factory()->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
    ]);

    expect($anomaly->product)->toBeInstanceOf(Product::class)
        ->and($anomaly->product->id)->toBe($product->id);
});
