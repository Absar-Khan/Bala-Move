<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddVehicle extends Component
{
    public $booking_id;
    public $type;

    /**
     * Create a new component instance.
     */
    public function __construct($referid, $type = "Booking")
    {
        $this->booking_id = $referid;
        $this->type = $type;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.add-vehicle');
    }
}
