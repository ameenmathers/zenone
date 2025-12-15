<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Table extends Component
{
    public function __construct(
        public array $headers = [],
        public bool $striped = true,
        public bool $hoverable = true,
    ) {}

    public function render(): View
    {
        return view('components.table');
    }
}
