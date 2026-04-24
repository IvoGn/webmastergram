<?php

namespace App\View\Components;

use Illuminate\View\Component;

class UserAvatar extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public ?string $avatarPath = null,
        public ?string $avatarUrl = null,
        public string $size = 'h-20 w-20'
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): \Illuminate\View\View|\Closure|string
    {
        return view('components.user-avatar');
    }
}