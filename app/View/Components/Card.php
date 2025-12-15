<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Card extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $subtitle = null,
        public bool $padded = true,
        public bool $hoverable = false,
    ) {}

    public function render(): View
    {
        return view('components.card');
    }
}
