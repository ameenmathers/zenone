<?php

namespace App\Services;

use App\DataTransferObjects\ForecastResult;
use App\Models\Forecast;
use App\Models\Product;
use App\Traits\CalculatesStatistics;
use Illuminate\Support\Collection;

class ForecastingService
{
    use CalculatesStatistics;

    protected int $lookbackDays = 30;
    protected int $coverageDays = 30;

    public function setLookbackDays(int $days): self
    {
        $this->lookbackDays = $days;

        return $this;
    }

    public function setCoverageDays(int $days): self
    {
        $this->coverageDays = $days;

        return $this;
    }

    public function generateForecast(Product $product): ForecastResult
    {
        $dailyAverage = $product->getDailyAverageUsage($this->lookbackDays);
        $stockOutDate = $product->predictStockOutDate();
        $daysUntilStockout = $product->getDaysUntilStockout();
        $recommendedQuantity = $product->calculateReorderQuantity($this->coverageDays);
        $potentialSavings = $product->calculatePotentialSavings();
        $urgency = $product->determineUrgency();

        return new ForecastResult(
            productId: $product->id,
            stockOutDate: $stockOutDate,
            recommendedQuantity: $recommendedQuantity,
            potentialSavings: $potentialSavings,
            dailyAverageUsage: $dailyAverage,
            daysUntilStockout: $daysUntilStockout,
            urgency: $urgency,
        );
    }

    public function generateAndStoreForecast(Product $product): Forecast
    {
        $result = $this->generateForecast($product);

        return Forecast::create($result->toArray());
    }

    public function generateAllForecasts(): Collection
    {
        return Product::with('usageRecords')
            ->get()
            ->map(fn (Product $product) => $this->generateAndStoreForecast($product));
    }

    public function getProductsNeedingReorder(): Collection
    {
        return Product::with('latestForecast')
            ->get()
            ->filter(function (Product $product) {
                $forecast = $product->latestForecast;

                if (!$forecast) {
                    return false;
                }

                return in_array($forecast->urgency, ['high', 'critical']);
            });
    }

    public function calculateTotalPotentialSavings(): float
    {
        return Forecast::query()
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('forecasts')
                    ->groupBy('product_id');
            })
            ->sum('potential_savings');
    }

    public function getDashboardMetrics(): array
    {
        $latestForecasts = Forecast::query()
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('forecasts')
                    ->groupBy('product_id');
            })
            ->get();

        return [
            'total_products' => Product::count(),
            'low_stock_products' => Product::lowStock()->count(),
            'critical_items' => $latestForecasts->where('urgency', 'critical')->count(),
            'high_priority_items' => $latestForecasts->where('urgency', 'high')->count(),
            'total_potential_savings' => $latestForecasts->sum('potential_savings'),
            'average_days_until_stockout' => $latestForecasts->avg('days_until_stockout'),
        ];
    }
}
