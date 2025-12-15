<?php

namespace App\Http\Controllers;

use App\Http\Requests\CsvImportRequest;
use App\Models\CsvImport;
use App\Services\AnomalyDetectionService;
use App\Services\CsvImportService;
use App\Services\ForecastingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CsvImportController extends Controller
{
    public function __construct(
        protected CsvImportService $csvImportService,
        protected ForecastingService $forecastingService,
        protected AnomalyDetectionService $anomalyDetectionService,
    ) {}

    public function create(): View
    {
        $recentImports = CsvImport::orderBy('created_at', 'desc')->take(5)->get();

        return view('imports.create', compact('recentImports'));
    }

    public function store(CsvImportRequest $request): RedirectResponse
    {
        $result = $this->csvImportService->import($request->file('csv_file'));

        if (!$result->success) {
            return back()->withErrors(['csv_file' => 'Import failed: ' . implode(', ', $result->errors)]);
        }

        $this->forecastingService->generateAllForecasts();
        $this->anomalyDetectionService->detectAllAnomalies();

        return redirect()
            ->route('dashboard')
            ->with('success', "Successfully imported {$result->imported} records. {$result->failed} failed.");
    }
}
