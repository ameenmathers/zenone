<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'DentalStock AI' }} - Inventory Forecasting</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full">
    <div class="min-h-full">
        <nav class="bg-white border-b border-gray-200">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 justify-between">
                    <div class="flex">
                        <div class="flex flex-shrink-0 items-center">
                            <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <span class="ml-2 text-xl font-bold text-gray-900">DentalStock AI</span>
                        </div>
                        <div class="hidden sm:ml-8 sm:flex sm:space-x-8">
                            <a href="{{ route('dashboard') }}" @class([
                                'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium',
                                'border-indigo-500 text-gray-900' => request()->routeIs('dashboard'),
                                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' => !request()->routeIs('dashboard'),
                            ])>
                                Dashboard
                            </a>
                            <a href="{{ route('products.index') }}" @class([
                                'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium',
                                'border-indigo-500 text-gray-900' => request()->routeIs('products.*'),
                                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' => !request()->routeIs('products.*'),
                            ])>
                                Products
                            </a>
                            <a href="{{ route('forecasts.index') }}" @class([
                                'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium',
                                'border-indigo-500 text-gray-900' => request()->routeIs('forecasts.*'),
                                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' => !request()->routeIs('forecasts.*'),
                            ])>
                                Forecasts
                            </a>
                            <a href="{{ route('anomalies.index') }}" @class([
                                'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium',
                                'border-indigo-500 text-gray-900' => request()->routeIs('anomalies.*'),
                                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' => !request()->routeIs('anomalies.*'),
                            ])>
                                Anomalies
                            </a>
                            <a href="{{ route('import.create') }}" @class([
                                'inline-flex items-center border-b-2 px-1 pt-1 text-sm font-medium',
                                'border-indigo-500 text-gray-900' => request()->routeIs('import.*'),
                                'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' => !request()->routeIs('import.*'),
                            ])>
                                Import Data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @if(session('success'))
                    <div class="mb-6">
                        <x-alert type="success" dismissible>
                            {{ session('success') }}
                        </x-alert>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6">
                        <x-alert type="error" dismissible>
                            {{ session('error') }}
                        </x-alert>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
