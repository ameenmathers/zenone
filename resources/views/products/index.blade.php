<x-layouts.app title="Products">
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Products</h1>
            <p class="mt-1 text-sm text-gray-500">Manage your dental supply inventory</p>
        </div>
    </div>

    <x-card :padded="false">
        <x-slot:header>
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div>
                    <select name="category" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="urgency" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">All Urgencies</option>
                        <option value="critical" @selected(request('urgency') === 'critical')>Critical</option>
                        <option value="high" @selected(request('urgency') === 'high')>High</option>
                        <option value="medium" @selected(request('urgency') === 'medium')>Medium</option>
                        <option value="low" @selected(request('urgency') === 'low')>Low</option>
                    </select>
                </div>
                <x-button type="submit" variant="secondary">Filter</x-button>
            </form>
        </x-slot:header>

        <x-table :headers="['Product', 'Category', 'Stock', 'Min Stock', 'Unit Cost', 'Urgency', 'Actions']">
            @forelse($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">{{ $product->name }}</div>
                        <div class="text-sm text-gray-500">{{ $product->sku }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $product->category ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span @class([
                            'text-sm font-medium',
                            'text-red-600' => $product->isLowStock(),
                            'text-gray-900' => !$product->isLowStock(),
                        ])>
                            {{ $product->current_stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $product->minimum_stock }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${{ number_format($product->unit_cost, 2) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($product->latestForecast)
                            <x-badge :variant="$product->latestForecast->urgency">
                                {{ ucfirst($product->latestForecast->urgency) }}
                            </x-badge>
                        @else
                            <x-badge variant="default">No Data</x-badge>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <x-button href="{{ route('products.show', $product) }}" variant="ghost" size="sm">
                            View
                        </x-button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        No products found. <a href="{{ route('import.create') }}" class="text-indigo-600 hover:text-indigo-500">Import data</a> to get started.
                    </td>
                </tr>
            @endforelse
        </x-table>

        @if($products->hasPages())
            <x-slot:footer>
                {{ $products->links() }}
            </x-slot:footer>
        @endif
    </x-card>
</x-layouts.app>
