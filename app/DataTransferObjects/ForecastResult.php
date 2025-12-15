<?php

namespace App\DataTransferObjects;

use Carbon\Carbon;

readonly class ForecastResult
{
    public function __construct(
        public int $productId,
        public ?Carbon $stockOutDate,
        public int $recommendedQuantity,
        public float $potentialSavings,
        public float $dailyAverageUsage,
        public ?int $daysUntilStockout,
        public string $urgency,
    ) {}

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'stock_out_date' => $this->stockOutDate?->toDateString(),
            'recommended_quantity' => $this->recommendedQuantity,
            'potential_savings' => $this->potentialSavings,
            'daily_average_usage' => $this->dailyAverageUsage,
            'days_until_stockout' => $this->daysUntilStockout,
            'urgency' => $this->urgency,
        ];
    }
}
