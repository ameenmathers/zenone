<?php

use App\Models\Anomaly;
use App\Models\Product;
use App\Models\UsageRecord;

it('displays anomalies list', function () {
    $response = $this->get(route('anomalies.index'));

    $response->assertStatus(200)
        ->assertSee('Usage Anomalies');
});

it('shows anomaly statistics', function () {
    $response = $this->get(route('anomalies.index'));

    $response->assertStatus(200)
        ->assertSee('Total Anomalies');
});

it('filters anomalies by type', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    Anomaly::factory()->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'type' => 'spike',
    ]);

    $response = $this->get(route('anomalies.index', ['type' => 'spike']));

    $response->assertStatus(200);
});

it('acknowledges anomaly', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    $anomaly = Anomaly::factory()->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'acknowledged' => false,
    ]);

    $response = $this->post(route('anomalies.acknowledge', $anomaly));

    $response->assertRedirect()
        ->assertSessionHas('success');

    expect($anomaly->fresh()->acknowledged)->toBeTrue();
});

it('runs anomaly detection', function () {
    $response = $this->post(route('anomalies.detect'));

    $response->assertRedirect()
        ->assertSessionHas('success');
});

it('filters unacknowledged anomalies', function () {
    $product = Product::factory()->create();
    $usageRecord = UsageRecord::factory()->create(['product_id' => $product->id]);

    Anomaly::factory()->create([
        'product_id' => $product->id,
        'usage_record_id' => $usageRecord->id,
        'acknowledged' => false,
    ]);

    $response = $this->get(route('anomalies.index', ['unacknowledged' => '1']));

    $response->assertStatus(200);
});
