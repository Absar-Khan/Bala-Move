<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddDispatchNote extends Component
{
    public $booking_id;
    public $type;
    public $bookingdata;

    /**
     * Create a new component instance.
     */
    public function __construct($referid, $type = "Booking", $bookingdata)
    {
        $this->booking_id = $referid;
        $this->type = $type;
        $this->bookingdata = $bookingdata;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.add-dispatch-note');
    }
}
