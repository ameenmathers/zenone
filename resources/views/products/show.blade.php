<x-layouts.app :title="$product->name">
    <div class="mb-8">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                <p class="text-sm text-gray-500">SKU: {{ $product->sku }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <x-stats-card
            title="Current Stock"
            :value="$product->current_stock"
            :subtitle="'Minimum: ' . $product->minimum_stock"
            icon="package"
            :color="$product->isLowStock() ? 'red' : 'indigo'"
        />
        <x-stats-card
            title="Daily Average Usage"
            :value="number_format($product->getDailyAverageUsage(), 1)"
            subtitle="Last 30 days"
            icon="chart"
            color="blue"
        />
        <x-stats-card
            title="Days Until Stockout"
            :value="$product->getDaysUntilStockout() ?? 'N/A'"
            :subtitle="$product->predictStockOutDate()?->format('M d, Y') ?? 'Unknown'"
            icon="clock"
            :color="($product->getDaysUntilStockout() ?? 999) <= 7 ? 'red' : 'emerald'"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-card title="Product Details">
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Category</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $product->category ?? 'Uncategorized' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Unit Cost</dt>
                    <dd class="mt-1 text-sm text-gray-900">${{ number_format($product->unit_cost, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Lead Time</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $product->lead_time_days }} days</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Stock Status</dt>
                    <dd class="mt-1">
                        @if($product->isLowStock())
                            <x-badge variant="danger">Low Stock</x-badge>
                        @else
                            <x-badge variant="success">In Stock</x-badge>
                        @endif
                    </dd>
                </div>
            </dl>
        </x-card>

        <x-card title="Forecast Summary">
            @if($product->latestForecast)
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Recommended Reorder</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->latestForecast->recommended_quantity }} units</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Potential Savings</dt>
                        <dd class="mt-1 text-sm text-emerald-600 font-medium">${{ number_format($product->latestForecast->potential_savings, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Urgency Level</dt>
                        <dd class="mt-1">
                            <x-badge :variant="$product->latestForecast->urgency">
                                {{ ucfirst($product->latestForecast->urgency) }}
                            </x-badge>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Forecast Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->latestForecast->created_at->format('M d, Y') }}</dd>
                    </div>
                </dl>
            @else
                <p class="text-gray-500 text-sm">No forecast data available.</p>
            @endif
            <x-slot:footer>
                <form action="{{ route('products.forecast', $product) }}" method="POST">
                    @csrf
                    <x-button type="submit" variant="primary" size="sm">
                        Regenerate Forecast
                    </x-button>
                </form>
            </x-slot:footer>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card title="Usage Trend (Last 30 Days)">
            @if($usageTrend->isEmpty())
                <p class="text-gray-500 text-sm">No usage data available.</p>
            @else
                <div class="h-64 flex items-end gap-1">
                    @php
                        $maxUsage = $usageTrend->max() ?: 1;
                    @endphp
                    @foreach($usageTrend as $date => $usage)
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-indigo-500 rounded-t transition-all hover:bg-indigo-600"
                                 style="height: {{ ($usage / $maxUsage) * 100 }}%"
                                 title="{{ $date }}: {{ $usage }} units"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between mt-2 text-xs text-gray-500">
                    <span>{{ $usageTrend->keys()->first() }}</span>
                    <span>{{ $usageTrend->keys()->last() }}</span>
                </div>
            @endif
        </x-card>

        <x-card title="Recent Anomalies">
            @if($product->anomalies->isEmpty())
                <p class="text-gray-500 text-sm">No anomalies detected for this product.</p>
            @else
                <div class="space-y-3">
                    @foreach($product->anomalies as $anomaly)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $anomaly->detected_date->format('M d, Y') }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $anomaly->actual_usage }} used (expected {{ $anomaly->expected_usage }})
                                </p>
                            </div>
                            <x-badge :variant="$anomaly->type === 'spike' ? 'danger' : 'warning'">
                                {{ ucfirst($anomaly->type) }}: {{ number_format(abs($anomaly->deviation_percentage), 1) }}%
                            </x-badge>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>
