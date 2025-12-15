<?php

use App\Traits\CalculatesStatistics;

beforeEach(function () {
    $this->calculator = new class {
        use CalculatesStatistics;
    };
});

it('calculates mean correctly', function () {
    $values = collect([10, 20, 30, 40, 50]);

    $mean = $this->calculator->calculateMean($values);

    expect($mean)->toBe(30.0);
});

it('calculates median for odd count', function () {
    $values = collect([1, 3, 5, 7, 9]);

    $median = $this->calculator->calculateMedian($values);

    expect($median)->toBe(5.0);
});

it('calculates median for even count', function () {
    $values = collect([1, 2, 3, 4]);

    $median = $this->calculator->calculateMedian($values);

    expect($median)->toBe(2.5);
});

it('calculates standard deviation', function () {
    $values = collect([2, 4, 4, 4, 5, 5, 7, 9]);

    $stdDev = $this->calculator->calculateStandardDeviation($values);

    expect($stdDev)->toBeGreaterThan(0);
});

it('identifies outliers', function () {
    $mean = 10;
    $stdDev = 2;

    expect($this->calculator->isOutlier(15, $mean, $stdDev))->toBeTrue()
        ->and($this->calculator->isOutlier(11, $mean, $stdDev))->toBeFalse();
});

it('calculates percentage change', function () {
    expect($this->calculator->calculatePercentageChange(100, 150))->toBe(50.0)
        ->and($this->calculator->calculatePercentageChange(100, 50))->toBe(-50.0);
});

it('calculates moving average', function () {
    $values = collect([1, 2, 3, 4, 5, 6, 7, 8, 9, 10]);

    $movingAvg = $this->calculator->calculateMovingAverage($values, 3);

    expect($movingAvg)->toHaveCount(8);
});

it('calculates trend slope', function () {
    $increasing = collect([1, 2, 3, 4, 5]);
    $decreasing = collect([5, 4, 3, 2, 1]);

    expect($this->calculator->calculateTrendSlope($increasing))->toBeGreaterThan(0)
        ->and($this->calculator->calculateTrendSlope($decreasing))->toBeLessThan(0);
});

it('handles empty collections', function () {
    $empty = collect();

    expect($this->calculator->calculateMean($empty))->toBe(0.0)
        ->and($this->calculator->calculateMedian($empty))->toBe(0.0)
        ->and($this->calculator->calculateStandardDeviation($empty))->toBe(0.0);
});
