<x-layouts.app title="Forecasts">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Stock Forecasts</h1>
            <p class="mt-1 text-sm text-gray-500">AI-generated predictions for your inventory</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <form action="{{ route('forecasts.regenerate') }}" method="POST" class="inline">
                @csrf
                <x-button type="submit" variant="primary">
                    Regenerate All
                </x-button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
        <x-stats-card
            title="Total Products"
            :value="$metrics['total_products']"
            icon="package"
            color="indigo"
        />
        <x-stats-card
            title="Critical Items"
            :value="$metrics['critical_items']"
            icon="alert"
            color="red"
        />
        <x-stats-card
            title="High Priority"
            :value="$metrics['high_priority_items']"
            icon="alert"
            color="amber"
        />
        <x-stats-card
            title="Potential Savings"
            :value="'$' . number_format($metrics['total_potential_savings'], 2)"
            icon="currency"
            color="emerald"
        />
    </div>

    <x-card :padded="false">
        <x-slot:header>
            <form method="GET" class="flex flex-wrap gap-4">
                <select name="urgency" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">All Urgencies</option>
                    <option value="critical" @selected(request('urgency') === 'critical')>Critical</option>
                    <option value="high" @selected(request('urgency') === 'high')>High</option>
                    <option value="medium" @selected(request('urgency') === 'medium')>Medium</option>
                    <option value="low" @selected(request('urgency') === 'low')>Low</option>
                </select>
                <select name="sort" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="days_until_stockout" @selected(request('sort') === 'days_until_stockout')>Days Until Stockout</option>
                    <option value="recommended_quantity" @selected(request('sort') === 'recommended_quantity')>Reorder Quantity</option>
                    <option value="potential_savings" @selected(request('sort') === 'potential_savings')>Potential Savings</option>
                </select>
                <select name="direction" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="asc" @selected(request('direction') === 'asc')>Ascending</option>
                    <option value="desc" @selected(request('direction') === 'desc')>Descending</option>
                </select>
                <x-button type="submit" variant="secondary" size="sm">Apply</x-button>
            </form>
        </x-slot:header>

        <x-table :headers="['Product', 'Current Stock', 'Daily Usage', 'Stock Out Date', 'Days Left', 'Reorder Qty', 'Savings', 'Urgency']">
            @forelse($forecasts as $forecast)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('products.show', $forecast->product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                            {{ $forecast->product->name }}
                        </a>
                        <p class="text-xs text-gray-500">{{ $forecast->product->sku }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $forecast->product->current_stock }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($forecast->daily_average_usage, 1) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $forecast->stock_out_date?->format('M d, Y') ?? 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($forecast->days_until_stockout !== null)
                            <span @class([
                                'text-sm font-medium',
                                'text-red-600' => $forecast->days_until_stockout <= 7,
                                'text-amber-600' => $forecast->days_until_stockout > 7 && $forecast->days_until_stockout <= 14,
                                'text-green-600' => $forecast->days_until_stockout > 14,
                            ])>
                                {{ $forecast->days_until_stockout }} days
                            </span>
                        @else
                            <span class="text-sm text-gray-500">N/A</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $forecast->recommended_quantity }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-600 font-medium">
                        ${{ number_format($forecast->potential_savings, 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <x-badge :variant="$forecast->urgency">
                            {{ ucfirst($forecast->urgency) }}
                        </x-badge>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        No forecasts available. <a href="{{ route('import.create') }}" class="text-indigo-600 hover:text-indigo-500">Import data</a> to generate forecasts.
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if($forecasts->hasPages())
            <x-slot:footer>
                {{ $forecasts->links() }}
            </x-slot:footer>
        @endif
    </x-card>
</x-layouts.app>
