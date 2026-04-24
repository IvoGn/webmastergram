<?php

namespace App\View\Components;

use Illuminate\View\Component;

class LikeButton extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public bool $liked = false,
        public string $postId
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): \Illuminate\View\View|\Closure|string
    {
        return view('components.like-button');
    }
}