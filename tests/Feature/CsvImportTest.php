<?php

use App\Models\CsvImport;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('displays import page', function () {
    $response = $this->get(route('import.create'));

    $response->assertStatus(200)
        ->assertSee('Import Usage Data')
        ->assertSee('CSV Format');
});

it('shows recent imports', function () {
    CsvImport::factory()->create(['filename' => 'test-import.csv']);

    $response = $this->get(route('import.create'));

    $response->assertStatus(200)
        ->assertSee('test-import.csv');
});

it('imports valid csv file', function () {
    Storage::fake('local');

    $csvContent = "sku,name,date,quantity,category\nTEST-001,Test Product,2024-01-15,10,PPE";
    $file = UploadedFile::fake()->createWithContent('usage.csv', $csvContent);

    $response = $this->post(route('import.store'), [
        'csv_file' => $file,
    ]);

    $response->assertRedirect(route('dashboard'))
        ->assertSessionHas('success');

    expect(Product::where('sku', 'TEST-001')->exists())->toBeTrue();
});

it('rejects non-csv files', function () {
    $file = UploadedFile::fake()->create('document.pdf', 100);

    $response = $this->post(route('import.store'), [
        'csv_file' => $file,
    ]);

    $response->assertSessionHasErrors('csv_file');
});

it('validates required file', function () {
    $response = $this->post(route('import.store'), []);

    $response->assertSessionHasErrors('csv_file');
});

it('creates products from csv', function () {
    Storage::fake('local');

    $csvContent = implode("\n", [
        'sku,name,date,quantity,category,unit_cost',
        'DG-001,Dental Gloves,2024-01-15,50,PPE,5.99',
        'DM-001,Dental Masks,2024-01-15,30,PPE,3.99',
    ]);

    $file = UploadedFile::fake()->createWithContent('usage.csv', $csvContent);

    $this->post(route('import.store'), ['csv_file' => $file]);

    expect(Product::count())->toBe(2)
        ->and(Product::where('sku', 'DG-001')->first()->name)->toBe('Dental Gloves');
});

it('generates forecasts after import', function () {
    Storage::fake('local');

    $csvContent = "sku,name,date,quantity\nTEST-001,Test Product,2024-01-15,10";
    $file = UploadedFile::fake()->createWithContent('usage.csv', $csvContent);

    $this->post(route('import.store'), ['csv_file' => $file]);

    $product = Product::where('sku', 'TEST-001')->first();

    expect($product->forecasts()->count())->toBeGreaterThanOrEqual(1);
});
