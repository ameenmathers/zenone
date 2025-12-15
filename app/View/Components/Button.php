<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Button extends Component
{
    public function __construct(
        public string $variant = 'primary',
        public string $size = 'md',
        public string $type = 'button',
        public bool $disabled = false,
        public ?string $href = null,
    ) {}

    public function variantClasses(): string
    {
        return match ($this->variant) {
            'primary' => 'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-500',
            'secondary' => 'bg-gray-200 text-gray-900 hover:bg-gray-300 focus:ring-gray-500',
            'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-500',
            'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
            'warning' => 'bg-amber-500 text-white hover:bg-amber-600 focus:ring-amber-500',
            'ghost' => 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500',
            default => 'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-500',
        };
    }

    public function sizeClasses(): string
    {
        return match ($this->size) {
            'xs' => 'px-2.5 py-1.5 text-xs',
            'sm' => 'px-3 py-2 text-sm',
            'md' => 'px-4 py-2 text-sm',
            'lg' => 'px-4 py-2 text-base',
            'xl' => 'px-6 py-3 text-base',
            default => 'px-4 py-2 text-sm',
        };
    }

    public function render(): View
    {
        return view('components.button');
    }
}
