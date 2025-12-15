<x-layouts.app title="Import Data">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Import Usage Data</h1>
        <p class="mt-1 text-sm text-gray-500">Upload a CSV file with your product usage data</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card title="Upload CSV File">
                <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">CSV File</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-indigo-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="csv_file" class="relative cursor-pointer rounded-md font-medium text-indigo-600 hover:text-indigo-500">
                                        <span>Upload a file</span>
                                        <input id="csv_file" name="csv_file" type="file" accept=".csv" class="sr-only" required>
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">CSV up to 10MB</p>
                            </div>
                        </div>
                        @error('csv_file')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <x-button type="submit" variant="primary">
                            Import Data
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="CSV Format">
                <div class="space-y-4">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Required Columns</h4>
                        <ul class="mt-2 text-sm text-gray-600 space-y-1">
                            <li><code class="bg-gray-100 px-1 rounded">sku</code> - Product SKU</li>
                            <li><code class="bg-gray-100 px-1 rounded">date</code> - Usage date (YYYY-MM-DD)</li>
                            <li><code class="bg-gray-100 px-1 rounded">quantity</code> - Units used</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">Optional Columns</h4>
                        <ul class="mt-2 text-sm text-gray-600 space-y-1">
                            <li><code class="bg-gray-100 px-1 rounded">name</code> - Product name</li>
                            <li><code class="bg-gray-100 px-1 rounded">category</code> - Category</li>
                            <li><code class="bg-gray-100 px-1 rounded">unit_cost</code> - Cost per unit</li>
                            <li><code class="bg-gray-100 px-1 rounded">current_stock</code> - Current inventory</li>
                        </ul>
                    </div>
                </div>
            </x-card>

            <x-card title="Example CSV">
                <pre class="text-xs bg-gray-50 p-3 rounded-lg overflow-x-auto">sku,name,date,quantity,category
DG-001,Dental Gloves,2024-01-01,50,PPE
DM-002,Dental Masks,2024-01-01,30,PPE
SY-003,Syringes,2024-01-01,20,Disposables</pre>
            </x-card>

            @if($recentImports->isNotEmpty())
                <x-card title="Recent Imports">
                    <div class="space-y-3">
                        @foreach($recentImports as $import)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-900 truncate max-w-[150px]" title="{{ $import->filename }}">
                                    {{ $import->filename }}
                                </span>
                                <x-badge :variant="match($import->status) { 'completed' => 'success', 'failed' => 'danger', default => 'warning' }">
                                    {{ ucfirst($import->status) }}
                                </x-badge>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>
    </div>
</x-layouts.app>
