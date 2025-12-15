<?php

use App\Models\Forecast;
use App\Models\Product;

it('displays forecasts list', function () {
    $response = $this->get(route('forecasts.index'));

    $response->assertStatus(200)
        ->assertSee('Stock Forecasts');
});

it('shows forecast metrics', function () {
    $response = $this->get(route('forecasts.index'));

    $response->assertStatus(200)
        ->assertSee('Total Products')
        ->assertSee('Potential Savings');
});

it('filters forecasts by urgency', function () {
    $criticalProduct = Product::factory()->create(['name' => 'Critical Product']);
    $lowProduct = Product::factory()->create(['name' => 'Low Priority']);

    Forecast::factory()->create([
        'product_id' => $criticalProduct->id,
        'urgency' => 'critical',
    ]);

    Forecast::factory()->create([
        'product_id' => $lowProduct->id,
        'urgency' => 'low',
    ]);

    $response = $this->get(route('forecasts.index', ['urgency' => 'critical']));

    $response->assertStatus(200)
        ->assertSee('Critical Product')
        ->assertDontSee('Low Priority');
});

it('sorts forecasts by days until stockout', function () {
    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();

    Forecast::factory()->create([
        'product_id' => $product1->id,
        'days_until_stockout' => 5,
    ]);

    Forecast::factory()->create([
        'product_id' => $product2->id,
        'days_until_stockout' => 20,
    ]);

    $response = $this->get(route('forecasts.index', [
        'sort' => 'days_until_stockout',
        'direction' => 'asc',
    ]));

    $response->assertStatus(200);
});

it('regenerates all forecasts', function () {
    Product::factory()->count(3)->create();

    $response = $this->post(route('forecasts.regenerate'));

    $response->assertRedirect()
        ->assertSessionHas('success');
});

it('displays forecast data in table', function () {
    $product = Product::factory()->create(['name' => 'Test Product']);

    Forecast::factory()->create([
        'product_id' => $product->id,
        'days_until_stockout' => 10,
        'recommended_quantity' => 50,
    ]);

    $response = $this->get(route('forecasts.index'));

    $response->assertStatus(200)
        ->assertSee('Test Product')
        ->assertSee('10 days');
});
