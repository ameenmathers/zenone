<x-layouts.app title="Anomalies">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Usage Anomalies</h1>
            <p class="mt-1 text-sm text-gray-500">Detected unusual patterns in product usage</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <form action="{{ route('anomalies.detect') }}" method="POST" class="inline">
                @csrf
                <x-button type="submit" variant="primary">
                    Run Detection
                </x-button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
        <x-stats-card
            title="Total Anomalies"
            :value="$stats['total_anomalies']"
            icon="alert"
            color="indigo"
        />
        <x-stats-card
            title="Unacknowledged"
            :value="$stats['unacknowledged']"
            icon="alert"
            color="red"
        />
        <x-stats-card
            title="Usage Spikes"
            :value="$stats['spikes']"
            icon="chart"
            color="amber"
        />
        <x-stats-card
            title="Avg Deviation"
            :value="number_format($stats['average_deviation'], 1) . '%'"
            icon="chart"
            color="blue"
        />
    </div>

    <x-card :padded="false">
        <x-slot:header>
            <form method="GET" class="flex flex-wrap gap-4">
                <select name="type" class="rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="">All Types</option>
                    <option value="spike" @selected(request('type') === 'spike')>Spikes</option>
                    <option value="drop" @selected(request('type') === 'drop')>Drops</option>
                </select>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="unacknowledged" value="1" @checked(request()->boolean('unacknowledged'))
                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    Unacknowledged only
                </label>
                <x-button type="submit" variant="secondary" size="sm">Filter</x-button>
            </form>
        </x-slot:header>

        <x-table :headers="['Product', 'Date', 'Expected', 'Actual', 'Deviation', 'Type', 'Status', 'Actions']">
            @forelse($anomalies as $anomaly)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('products.show', $anomaly->product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                            {{ $anomaly->product->name }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $anomaly->detected_date->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $anomaly->expected_usage }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $anomaly->actual_usage }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span @class([
                            'text-sm font-medium',
                            'text-red-600' => $anomaly->deviation_percentage > 0,
                            'text-blue-600' => $anomaly->deviation_percentage < 0,
                        ])>
                            {{ $anomaly->deviation_percentage > 0 ? '+' : '' }}{{ number_format($anomaly->deviation_percentage, 1) }}%
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <x-badge :variant="$anomaly->type === 'spike' ? 'danger' : 'warning'">
                            {{ ucfirst($anomaly->type) }}
                        </x-badge>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($anomaly->acknowledged)
                            <x-badge variant="success">Acknowledged</x-badge>
                        @else
                            <x-badge variant="default">Pending</x-badge>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @unless($anomaly->acknowledged)
                            <form action="{{ route('anomalies.acknowledge', $anomaly) }}" method="POST" class="inline">
                                @csrf
                                <x-button type="submit" variant="ghost" size="sm">
                                    Acknowledge
                                </x-button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                        No anomalies detected. This is good news!
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if($anomalies->hasPages())
            <x-slot:footer>
                {{ $anomalies->links() }}
            </x-slot:footer>
        @endif
    </x-card>
</x-layouts.app>
