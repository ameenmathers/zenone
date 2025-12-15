<?php

namespace App\Models\Concerns;

use Carbon\Carbon;
use Illuminate\Support\Collection;

trait HasForecasting
{
    public function getDailyAverageUsage(int $days = 30): float
    {
        $records = $this->usageRecords()
            ->where('date', '>=', now()->subDays($days))
            ->get();

        if ($records->isEmpty()) {
            return 0;
        }

        return round($records->avg('quantity_used'), 2);
    }

    public function getUsageTrend(int $days = 30): Collection
    {
        return $this->usageRecords()
            ->where('date', '>=', now()->subDays($days))
            ->orderBy('date')
            ->get()
            ->groupBy(fn ($record) => $record->date->format('Y-m-d'))
            ->map(fn ($group) => $group->sum('quantity_used'));
    }

    public function predictStockOutDate(): ?Carbon
    {
        $dailyAverage = $this->getDailyAverageUsage();

        if ($dailyAverage <= 0 || $this->current_stock <= 0) {
            return null;
        }

        $daysUntilStockout = (int) floor($this->current_stock / $dailyAverage);

        return now()->addDays($daysUntilStockout);
    }

    public function getDaysUntilStockout(): ?int
    {
        $stockOutDate = $this->predictStockOutDate();

        if (!$stockOutDate) {
            return null;
        }

        return (int) now()->diffInDays($stockOutDate);
    }

    public function calculateReorderQuantity(int $coverageDays = 30): int
    {
        $dailyAverage = $this->getDailyAverageUsage();
        $safetyStock = $this->minimum_stock;
        $leadTimeDemand = $dailyAverage * $this->lead_time_days;

        return (int) ceil(($dailyAverage * $coverageDays) + $safetyStock + $leadTimeDemand);
    }

    public function calculatePotentialSavings(): float
    {
        $optimalQuantity = $this->calculateReorderQuantity();
        $currentOverstock = max(0, $this->current_stock - $optimalQuantity);

        return round($currentOverstock * $this->unit_cost, 2);
    }

    public function determineUrgency(): string
    {
        $daysUntilStockout = $this->getDaysUntilStockout();

        if ($daysUntilStockout === null) {
            return 'low';
        }

        return match (true) {
            $daysUntilStockout <= $this->lead_time_days => 'critical',
            $daysUntilStockout <= $this->lead_time_days * 2 => 'high',
            $daysUntilStockout <= $this->lead_time_days * 3 => 'medium',
            default => 'low',
        };
    }
}
