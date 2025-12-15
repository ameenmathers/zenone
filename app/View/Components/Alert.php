<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Alert extends Component
{
    public function __construct(
        public string $type = 'info',
        public ?string $title = null,
        public bool $dismissible = false,
    ) {}

    public function typeClasses(): string
    {
        return match ($this->type) {
            'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
            'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
            'error' => 'bg-red-50 border-red-200 text-red-800',
            'info' => 'bg-blue-50 border-blue-200 text-blue-800',
            default => 'bg-gray-50 border-gray-200 text-gray-800',
        };
    }

    public function iconColorClass(): string
    {
        return match ($this->type) {
            'success' => 'text-emerald-500',
            'warning' => 'text-amber-500',
            'error' => 'text-red-500',
            'info' => 'text-blue-500',
            default => 'text-gray-500',
        };
    }

    public function render(): View
    {
        return view('components.alert');
    }
}
