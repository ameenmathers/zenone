<?php

use App\Models\Forecast;
use App\Models\Product;

it('displays dashboard page', function () {
    $response = $this->get(route('dashboard'));

    $response->assertStatus(200)
        ->assertSee('Inventory Dashboard');
});

it('shows product metrics', function () {
    Product::factory()->count(5)->create();

    $response = $this->get(route('dashboard'));

    $response->assertStatus(200)
        ->assertSee('Total Products');
});

it('shows critical items when present', function () {
    $product = Product::factory()->create(['name' => 'Critical Test Product']);

    Forecast::factory()->create([
        'product_id' => $product->id,
        'urgency' => 'critical',
        'days_until_stockout' => 3,
    ]);

    $response = $this->get(route('dashboard'));

    $response->assertStatus(200)
        ->assertSee('Critical Test Product');
});

it('shows empty state when no forecasts', function () {
    $response = $this->get(route('dashboard'));

    $response->assertStatus(200)
        ->assertSee('No forecast data available yet');
});

it('displays forecast table when data exists', function () {
    $product = Product::factory()->create();
    Forecast::factory()->create(['product_id' => $product->id]);

    $response = $this->get(route('dashboard'));

    $response->assertStatus(200)
        ->assertSee('Daily Usage');
});
