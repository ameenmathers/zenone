<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class Input extends Component
{
    public function __construct(
        public string $type = 'text',
        public ?string $label = null,
        public ?string $name = null,
        public ?string $error = null,
        public ?string $hint = null,
    ) {}

    public function render(): View
    {
        return view('components.input');
    }
}
