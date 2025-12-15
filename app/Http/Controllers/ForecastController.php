<?php

namespace App\Http\Controllers;

use App\Models\Forecast;
use App\Services\ForecastingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ForecastController extends Controller
{
    public function __construct(
        protected ForecastingService $forecastingService,
    ) {}

    public function index(Request $request): View
    {
        $query = Forecast::with('product')
            ->whereIn('id', function ($q) {
                $q->selectRaw('MAX(id)')
                    ->from('forecasts')
                    ->groupBy('product_id');
            });

        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        $sortField = $request->get('sort', 'days_until_stockout');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        $forecasts = $query->paginate(15);
        $metrics = $this->forecastingService->getDashboardMetrics();

        return view('forecasts.index', compact('forecasts', 'metrics'));
    }

    public function regenerate(): RedirectResponse
    {
        $this->forecastingService->generateAllForecasts();

        return back()->with('success', 'All forecasts regenerated successfully.');
    }
}
