<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ForecastingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ForecastingService $forecastingService,
    ) {}

    public function index(Request $request): View
    {
        $query = Product::with('latestForecast');

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('urgency')) {
            $query->whereHas('latestForecast', fn ($q) => $q->where('urgency', $request->urgency));
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('sku', 'like', "%{$request->search}%");
            });
        }

        $products = $query->paginate(15);
        $categories = Product::distinct()->pluck('category')->filter();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        $product->load(['usageRecords' => fn ($q) => $q->orderBy('date', 'desc')->take(30)]);
        $product->load(['anomalies' => fn ($q) => $q->orderBy('detected_date', 'desc')->take(10)]);
        $product->load('latestForecast');

        $usageTrend = $product->getUsageTrend(30);

        return view('products.show', compact('product', 'usageTrend'));
    }

    public function generateForecast(Product $product): RedirectResponse
    {
        $this->forecastingService->generateAndStoreForecast($product);

        return back()->with('success', 'Forecast generated successfully.');
    }
}
