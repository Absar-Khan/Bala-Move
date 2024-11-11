<?php

namespace App\View\Components\Auth;

use App\Helper\BookingStatus;
use App\Repositories\BookingRepository;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BookingList extends Component
{
    public $bookings;
    public $label;
    public $column;
    public $multiple;
    public $existing;

    /**
     * Create a new component instance.
     */
    public function __construct($label = null, $column = null, $multiple = null, $existing = null)
    {
        $bookingRepo = app(BookingRepository::class);
        $this->bookings = $bookingRepo->index(BookingStatus::ALL->value);
        $this->label = $label;
        $this->column = $column;
        $this->multiple = $multiple;
        $this->existing = $existing;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.auth.booking-list');
    }
}
