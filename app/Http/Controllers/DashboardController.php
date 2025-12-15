<?php

namespace App\Http\Controllers;

use App\Models\Anomaly;
use App\Models\Forecast;
use App\Models\Product;
use App\Services\AnomalyDetectionService;
use App\Services\ForecastingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected ForecastingService $forecastingService,
        protected AnomalyDetectionService $anomalyDetectionService,
    ) {}

    public function index(): View
    {
        $metrics = $this->forecastingService->getDashboardMetrics();
        $anomalyStats = $this->anomalyDetectionService->getAnomalyStatistics();

        $criticalProducts = Product::with('latestForecast')
            ->whereHas('latestForecast', fn ($q) => $q->whereIn('urgency', ['critical', 'high']))
            ->take(5)
            ->get();

        $recentAnomalies = $this->anomalyDetectionService->getRecentAnomalies(7)->take(5);

        $latestForecasts = Forecast::with('product')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('forecasts')
                    ->groupBy('product_id');
            })
            ->orderBy('days_until_stockout')
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'metrics',
            'anomalyStats',
            'criticalProducts',
            'recentAnomalies',
            'latestForecasts',
        ));
    }
}
