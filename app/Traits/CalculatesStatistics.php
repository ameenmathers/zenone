<?php

namespace App\Traits;

use Illuminate\Support\Collection;

trait CalculatesStatistics
{
    public function calculateMean(Collection $values): float
    {
        if ($values->isEmpty()) {
            return 0;
        }

        return round($values->avg(), 2);
    }

    public function calculateMedian(Collection $values): float
    {
        if ($values->isEmpty()) {
            return 0;
        }

        $sorted = $values->sort()->values();
        $count = $sorted->count();
        $middle = (int) floor($count / 2);

        if ($count % 2 === 0) {
            return round(($sorted[$middle - 1] + $sorted[$middle]) / 2, 2);
        }

        return round($sorted[$middle], 2);
    }

    public function calculateStandardDeviation(Collection $values): float
    {
        if ($values->count() < 2) {
            return 0;
        }

        $mean = $values->avg();
        $squaredDiffs = $values->map(fn ($value) => pow($value - $mean, 2));

        return round(sqrt($squaredDiffs->sum() / ($values->count() - 1)), 2);
    }

    public function calculateVariance(Collection $values): float
    {
        $stdDev = $this->calculateStandardDeviation($values);

        return round(pow($stdDev, 2), 2);
    }

    public function calculateZScore(float $value, float $mean, float $stdDev): float
    {
        if ($stdDev === 0.0) {
            return 0;
        }

        return round(($value - $mean) / $stdDev, 2);
    }

    public function isOutlier(float $value, float $mean, float $stdDev, float $threshold = 2.0): bool
    {
        $zScore = abs($this->calculateZScore($value, $mean, $stdDev));

        return $zScore > $threshold;
    }

    public function calculateMovingAverage(Collection $values, int $window = 7): Collection
    {
        if ($values->count() < $window) {
            return collect([$this->calculateMean($values)]);
        }

        return $values->sliding($window)->map(fn ($chunk) => round($chunk->avg(), 2));
    }

    public function calculatePercentageChange(float $oldValue, float $newValue): float
    {
        if ($oldValue === 0.0) {
            return $newValue > 0 ? 100 : 0;
        }

        return round((($newValue - $oldValue) / $oldValue) * 100, 2);
    }

    public function calculateTrendSlope(Collection $values): float
    {
        $n = $values->count();

        if ($n < 2) {
            return 0;
        }

        $xValues = collect(range(1, $n));
        $xMean = $xValues->avg();
        $yMean = $values->avg();

        $numerator = $xValues->zip($values)
            ->map(fn ($pair) => ($pair[0] - $xMean) * ($pair[1] - $yMean))
            ->sum();

        $denominator = $xValues->map(fn ($x) => pow($x - $xMean, 2))->sum();

        if ($denominator === 0.0) {
            return 0;
        }

        return round($numerator / $denominator, 4);
    }
}
