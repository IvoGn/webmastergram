<?php

namespace App\View\Components;

use Illuminate\View\Component;

class EmailVerificationWarning extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct() {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): \Illuminate\View\View|\Closure|string
    {
        return view('components.email-verification-warning');
    }
}