<?php

namespace App\Http\Controllers;

use App\Models\Anomaly;
use App\Services\AnomalyDetectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnomalyController extends Controller
{
    public function __construct(
        protected AnomalyDetectionService $anomalyDetectionService,
    ) {}

    public function index(Request $request): View
    {
        $query = Anomaly::with(['product', 'usageRecord']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->boolean('unacknowledged')) {
            $query->unacknowledged();
        }

        $anomalies = $query->orderBy('detected_date', 'desc')->paginate(15);
        $stats = $this->anomalyDetectionService->getAnomalyStatistics();

        return view('anomalies.index', compact('anomalies', 'stats'));
    }

    public function acknowledge(Anomaly $anomaly): RedirectResponse
    {
        $anomaly->acknowledge();

        return back()->with('success', 'Anomaly acknowledged.');
    }

    public function detect(): RedirectResponse
    {
        $detected = $this->anomalyDetectionService->detectAllAnomalies();

        return back()->with('success', "Detected {$detected->count()} anomalies.");
    }
}
