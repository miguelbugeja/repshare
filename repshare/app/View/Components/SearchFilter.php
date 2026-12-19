<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SearchFilter extends Component
{
    public string $action;
    public string $resetUrl;
    public string $placeholder;

    public function __construct($action, $resetUrl, $placeholder = 'Search...')
    {
        $this->action = $action;
        $this->resetUrl = $resetUrl;
        $this->placeholder = $placeholder;
    }

    public function render(): View|Closure|string
    {
        return view('components.search-filter');
    }
}
