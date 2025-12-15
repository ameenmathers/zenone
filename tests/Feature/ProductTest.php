<?php

use App\Models\Forecast;
use App\Models\Product;
use App\Models\UsageRecord;
use Carbon\Carbon;

it('displays products list', function () {
    Product::factory()->count(3)->create();

    $response = $this->get(route('products.index'));

    $response->assertStatus(200)
        ->assertSee('Products');
});

it('filters products by category', function () {
    Product::factory()->create(['name' => 'Gloves', 'category' => 'PPE']);
    Product::factory()->create(['name' => 'Syringe', 'category' => 'Disposables']);

    $response = $this->get(route('products.index', ['category' => 'PPE']));

    $response->assertStatus(200)
        ->assertSee('Gloves')
        ->assertDontSee('Syringe');
});

it('searches products by name', function () {
    Product::factory()->create(['name' => 'Dental Gloves']);
    Product::factory()->create(['name' => 'Syringes']);

    $response = $this->get(route('products.index', ['search' => 'Gloves']));

    $response->assertStatus(200)
        ->assertSee('Dental Gloves')
        ->assertDontSee('Syringes');
});

it('displays product detail page', function () {
    $product = Product::factory()->create(['name' => 'Test Product']);

    $response = $this->get(route('products.show', $product));

    $response->assertStatus(200)
        ->assertSee('Test Product');
});

it('shows product usage trend', function () {
    $product = Product::factory()->create();

    foreach (range(1, 10) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
        ]);
    }

    $response = $this->get(route('products.show', $product));

    $response->assertStatus(200)
        ->assertSee('Usage Trend');
});

it('generates forecast for product', function () {
    $product = Product::factory()->create();

    foreach (range(1, 10) as $day) {
        UsageRecord::factory()->create([
            'product_id' => $product->id,
            'date' => Carbon::now()->subDays($day),
            'quantity_used' => 5,
        ]);
    }

    $response = $this->post(route('products.forecast', $product));

    $response->assertRedirect()
        ->assertSessionHas('success');

    expect($product->forecasts()->count())->toBe(1);
});

it('filters products by urgency', function () {
    $criticalProduct = Product::factory()->create(['name' => 'Critical Item']);
    $lowProduct = Product::factory()->create(['name' => 'Low Priority Item']);

    Forecast::factory()->create(['product_id' => $criticalProduct->id, 'urgency' => 'critical']);
    Forecast::factory()->create(['product_id' => $lowProduct->id, 'urgency' => 'low']);

    $response = $this->get(route('products.index', ['urgency' => 'critical']));

    $response->assertStatus(200)
        ->assertSee('Critical Item')
        ->assertDontSee('Low Priority Item');
});
