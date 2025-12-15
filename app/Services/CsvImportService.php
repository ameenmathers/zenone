<?php

namespace App\Services;

use App\DataTransferObjects\ImportResult;
use App\Models\CsvImport;
use App\Models\Product;
use App\Models\UsageRecord;
use App\Traits\ParsesCsv;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class CsvImportService
{
    use ParsesCsv;

    public function __construct()
    {
        $this->setRequiredColumns(['sku', 'date', 'quantity']);
        $this->setColumnMapping([
            'product_sku' => 'sku',
            'product_code' => 'sku',
            'usage_date' => 'date',
            'quantity_used' => 'quantity',
            'amount' => 'quantity',
        ]);
    }

    public function import(UploadedFile $file): ImportResult
    {
        $csvImport = CsvImport::create([
            'filename' => $file->getClientOriginalName(),
            'status' => 'processing',
        ]);

        try {
            $result = $this->processFile($file);

            $csvImport->markAsCompleted($result->imported, $result->failed);

            return $result;
        } catch (Throwable $e) {
            $csvImport->markAsFailed($e->getMessage());

            return new ImportResult(
                success: false,
                imported: 0,
                failed: 0,
                errors: [$e->getMessage()]
            );
        }
    }

    protected function processFile(UploadedFile $file): ImportResult
    {
        $rows = $this->parseCsvFile($file);
        $imported = 0;
        $failed = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($rows as $index => $row) {
                $result = $this->processRow($row, $index + 2);

                if ($result === true) {
                    $imported++;
                } else {
                    $failed++;
                    $errors[] = $result;
                }
            }

            DB::commit();

            return new ImportResult(
                success: $failed === 0,
                imported: $imported,
                failed: $failed,
                errors: $errors
            );
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function processRow(array $row, int $lineNumber): bool|string
    {
        if (!isset($row['sku'], $row['date'], $row['quantity'])) {
            return "Line {$lineNumber}: Missing required columns";
        }

        $product = Product::where('sku', $row['sku'])->first();

        if (!$product) {
            $product = $this->createProductFromRow($row);
        }

        try {
            $date = Carbon::parse($row['date']);
        } catch (Throwable) {
            return "Line {$lineNumber}: Invalid date format";
        }

        $quantity = (int) $row['quantity'];

        if ($quantity < 0) {
            return "Line {$lineNumber}: Quantity cannot be negative";
        }

        UsageRecord::updateOrCreate(
            [
                'product_id' => $product->id,
                'date' => $date->toDateString(),
            ],
            ['quantity_used' => $quantity]
        );

        $this->updateProductStock($product, $quantity);

        return true;
    }

    protected function createProductFromRow(array $row): Product
    {
        return Product::create([
            'sku' => $row['sku'],
            'name' => $row['name'] ?? $row['sku'],
            'category' => $row['category'] ?? 'Uncategorized',
            'current_stock' => (int) ($row['current_stock'] ?? 100),
            'minimum_stock' => (int) ($row['minimum_stock'] ?? 10),
            'unit_cost' => (float) ($row['unit_cost'] ?? 0),
            'lead_time_days' => (int) ($row['lead_time_days'] ?? 7),
        ]);
    }

    protected function updateProductStock(Product $product, int $usedQuantity): void
    {
        $newStock = max(0, $product->current_stock - $usedQuantity);
        $product->update(['current_stock' => $newStock]);
    }
}
