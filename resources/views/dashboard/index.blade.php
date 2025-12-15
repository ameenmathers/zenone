<x-layouts.app title="Dashboard">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Inventory Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">AI-powered forecasting for your dental supplies</p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <x-stats-card
            title="Total Products"
            :value="$metrics['total_products']"
            icon="package"
            color="indigo"
        />
        <x-stats-card
            title="Low Stock Items"
            :value="$metrics['low_stock_products']"
            icon="alert"
            color="amber"
        />
        <x-stats-card
            title="Critical Items"
            :value="$metrics['critical_items']"
            icon="alert"
            color="red"
        />
        <x-stats-card
            title="Potential Savings"
            :value="'$' . number_format($metrics['total_potential_savings'], 2)"
            icon="currency"
            color="emerald"
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-card title="Critical & High Priority Items">
            @if($criticalProducts->isEmpty())
                <p class="text-gray-500 text-sm">No critical items at the moment.</p>
            @else
                <div class="space-y-4">
                    @foreach($criticalProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <a href="{{ route('products.show', $product) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                                    {{ $product->name }}
                                </a>
                                <p class="text-sm text-gray-500">SKU: {{ $product->sku }}</p>
                            </div>
                            <div class="text-right">
                                @if($product->latestForecast)
                                    <x-badge :variant="$product->latestForecast->urgency">
                                        {{ ucfirst($product->latestForecast->urgency) }}
                                    </x-badge>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $product->latestForecast->days_until_stockout ?? 'N/A' }} days left
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <x-slot:footer>
                <a href="{{ route('products.index', ['urgency' => 'critical']) }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                    View all critical items →
                </a>
            </x-slot:footer>
        </x-card>

        <x-card title="Recent Anomalies">
            @if($recentAnomalies->isEmpty())
                <p class="text-gray-500 text-sm">No anomalies detected recently.</p>
            @else
                <div class="space-y-4">
                    @foreach($recentAnomalies as $anomaly)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $anomaly->product->name }}</p>
                                <p class="text-sm text-gray-500">{{ $anomaly->detected_date->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <x-badge :variant="$anomaly->type === 'spike' ? 'danger' : 'warning'">
                                    {{ ucfirst($anomaly->type) }}: {{ number_format($anomaly->deviation_percentage, 1) }}%
                                </x-badge>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $anomaly->actual_usage }} vs {{ $anomaly->expected_usage }} expected
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <x-slot:footer>
                <a href="{{ route('anomalies.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                    View all anomalies →
                </a>
            </x-slot:footer>
        </x-card>
    </div>

    <x-card title="Stock Forecast Overview" subtitle="Products sorted by days until stockout">
        @if($latestForecasts->isEmpty())
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="mt-2 text-sm text-gray-500">No forecast data available yet.</p>
                <div class="mt-4">
                    <x-button href="{{ route('import.create') }}" variant="primary">
                        Import Usage Data
                    </x-button>
                </div>
            </div>
        @else
            <x-table :headers="['Product', 'Current Stock', 'Daily Usage', 'Days Until Stockout', 'Reorder Qty', 'Urgency']">
                @foreach($latestForecasts as $forecast)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('products.show', $forecast->product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                {{ $forecast->product->name }}
                            </a>
                            <p class="text-sm text-gray-500">{{ $forecast->product->sku }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $forecast->product->current_stock }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($forecast->daily_average_usage, 1) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($forecast->days_until_stockout)
                                <span @class([
                                    'font-medium',
                                    'text-red-600' => $forecast->days_until_stockout <= 7,
                                    'text-amber-600' => $forecast->days_until_stockout > 7 && $forecast->days_until_stockout <= 14,
                                    'text-gray-900' => $forecast->days_until_stockout > 14,
                                ])>
                                    {{ $forecast->days_until_stockout }} days
                                </span>
                            @else
                                <span class="text-gray-500">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $forecast->recommended_quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge :variant="$forecast->urgency">
                                {{ ucfirst($forecast->urgency) }}
                            </x-badge>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @endif
        <x-slot:footer>
            <div class="flex justify-between items-center">
                <a href="{{ route('forecasts.index') }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                    View all forecasts →
                </a>
                <form action="{{ route('forecasts.regenerate') }}" method="POST">
                    @csrf
                    <x-button type="submit" variant="secondary" size="sm">
                        Regenerate All Forecasts
                    </x-button>
                </form>
            </div>
        </x-slot:footer>
    </x-card>
</x-layouts.app>
