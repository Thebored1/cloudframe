<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class cnd extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public string $t1, public string $t2)
    {
        $this->t1 = $t1;
        $this->t2 = $t2;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.cnd');
    }
}
