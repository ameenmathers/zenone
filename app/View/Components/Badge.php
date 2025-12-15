<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Badge extends Component
{
    public function __construct(
        public string $variant = 'default',
        public string $size = 'md',
    ) {}

    public function variantClasses(): string
    {
        return match ($this->variant) {
            'success' => 'bg-emerald-100 text-emerald-800',
            'warning' => 'bg-amber-100 text-amber-800',
            'danger' => 'bg-red-100 text-red-800',
            'info' => 'bg-blue-100 text-blue-800',
            'primary' => 'bg-indigo-100 text-indigo-800',
            'critical' => 'bg-red-600 text-white',
            'high' => 'bg-orange-100 text-orange-800',
            'medium' => 'bg-yellow-100 text-yellow-800',
            'low' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function sizeClasses(): string
    {
        return match ($this->size) {
            'sm' => 'px-2 py-0.5 text-xs',
            'md' => 'px-2.5 py-0.5 text-sm',
            'lg' => 'px-3 py-1 text-sm',
            default => 'px-2.5 py-0.5 text-sm',
        };
    }

    public function render(): View
    {
        return view('components.badge');
    }
}
