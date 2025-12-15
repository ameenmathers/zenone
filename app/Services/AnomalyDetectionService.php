<?php

namespace App\Services;

use App\DataTransferObjects\AnomalyResult;
use App\Models\Anomaly;
use App\Models\Product;
use App\Models\UsageRecord;
use App\Traits\CalculatesStatistics;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AnomalyDetectionService
{
    use CalculatesStatistics;

    protected float $threshold = 2.0;
    protected int $lookbackDays = 30;

    public function setThreshold(float $threshold): self
    {
        $this->threshold = $threshold;

        return $this;
    }

    public function setLookbackDays(int $days): self
    {
        $this->lookbackDays = $days;

        return $this;
    }

    public function detectAnomalies(Product $product): Collection
    {
        $usageData = $product->usageRecords()
            ->orderBy('date', 'desc')
            ->take($this->lookbackDays)
            ->get();

        if ($usageData->count() < 7) {
            return collect();
        }

        $quantities = $usageData->pluck('quantity_used');
        $mean = $this->calculateMean($quantities);
        $stdDev = $this->calculateStandardDeviation($quantities);

        if ($stdDev === 0.0) {
            return collect();
        }

        return $usageData
            ->filter(fn (UsageRecord $record) => $this->isOutlier(
                $record->quantity_used,
                $mean,
                $stdDev,
                $this->threshold
            ))
            ->map(fn (UsageRecord $record) => $this->createAnomalyResult(
                $product,
                $record,
                $mean,
                $stdDev
            ));
    }

    protected function createAnomalyResult(
        Product $product,
        UsageRecord $record,
        float $mean,
        float $stdDev
    ): AnomalyResult {
        $deviationPercentage = $this->calculatePercentageChange($mean, $record->quantity_used);

        return new AnomalyResult(
            productId: $product->id,
            usageRecordId: $record->id,
            detectedDate: $record->date,
            expectedUsage: (int) round($mean),
            actualUsage: $record->quantity_used,
            deviationPercentage: $deviationPercentage,
            type: $record->quantity_used > $mean ? 'spike' : 'drop',
        );
    }

    public function detectAndStoreAnomalies(Product $product): Collection
    {
        $anomalies = $this->detectAnomalies($product);

        return $anomalies->map(function (AnomalyResult $result) {
            return Anomaly::firstOrCreate(
                [
                    'product_id' => $result->productId,
                    'usage_record_id' => $result->usageRecordId,
                ],
                $result->toArray()
            );
        });
    }

    public function detectAllAnomalies(): Collection
    {
        return Product::with('usageRecords')
            ->get()
            ->flatMap(fn (Product $product) => $this->detectAndStoreAnomalies($product));
    }

    public function getRecentAnomalies(int $days = 7): Collection
    {
        return Anomaly::with(['product', 'usageRecord'])
            ->where('detected_date', '>=', Carbon::now()->subDays($days))
            ->orderBy('detected_date', 'desc')
            ->get();
    }

    public function getUnacknowledgedAnomalies(): Collection
    {
        return Anomaly::with(['product', 'usageRecord'])
            ->unacknowledged()
            ->orderBy('deviation_percentage', 'desc')
            ->get();
    }

    public function getAnomalyStatistics(): array
    {
        $anomalies = Anomaly::all();

        return [
            'total_anomalies' => $anomalies->count(),
            'unacknowledged' => $anomalies->where('acknowledged', false)->count(),
            'spikes' => $anomalies->where('type', 'spike')->count(),
            'drops' => $anomalies->where('type', 'drop')->count(),
            'average_deviation' => round($anomalies->avg('deviation_percentage'), 2),
        ];
    }
}
