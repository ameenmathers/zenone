<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class StatsCard extends Component
{
    public function __construct(
        public string $title,
        public string|int|float $value,
        public ?string $subtitle = null,
        public ?string $icon = null,
        public string $trend = 'neutral',
        public ?string $trendValue = null,
        public string $color = 'indigo',
    ) {}

    public function iconBackgroundClass(): string
    {
        return match ($this->color) {
            'indigo' => 'bg-indigo-100',
            'emerald' => 'bg-emerald-100',
            'amber' => 'bg-amber-100',
            'red' => 'bg-red-100',
            'blue' => 'bg-blue-100',
            default => 'bg-gray-100',
        };
    }

    public function iconColorClass(): string
    {
        return match ($this->color) {
            'indigo' => 'text-indigo-600',
            'emerald' => 'text-emerald-600',
            'amber' => 'text-amber-600',
            'red' => 'text-red-600',
            'blue' => 'text-blue-600',
            default => 'text-gray-600',
        };
    }

    public function trendColorClass(): string
    {
        return match ($this->trend) {
            'up' => 'text-emerald-600',
            'down' => 'text-red-600',
            default => 'text-gray-500',
        };
    }

    public function render(): View
    {
        return view('components.stats-card');
    }
}
