<?php

namespace App\DataTransferObjects;

use Carbon\Carbon;

readonly class AnomalyResult
{
    public function __construct(
        public int $productId,
        public int $usageRecordId,
        public Carbon $detectedDate,
        public int $expectedUsage,
        public int $actualUsage,
        public float $deviationPercentage,
        public string $type,
    ) {}

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'usage_record_id' => $this->usageRecordId,
            'detected_date' => $this->detectedDate->toDateString(),
            'expected_usage' => $this->expectedUsage,
            'actual_usage' => $this->actualUsage,
            'deviation_percentage' => $this->deviationPercentage,
            'type' => $this->type,
        ];
    }
}
