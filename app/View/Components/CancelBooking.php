<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CancelBooking extends Component
{
    public $bookingid;

    /**
     * Create a new component instance.
     */
    public function __construct($bookingid)
    {
        $this->bookingid = $bookingid;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.cancel-booking');
    }
}
