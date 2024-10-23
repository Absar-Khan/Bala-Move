<?php

namespace App\View\Components\Auth;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EmployeeList extends Component
{
    public $label = null;
    public $loopData = [];
    public $existingId = null;

    /**
     * Create a new component instance.
     */
    public function __construct($label, $existingId = null)
    {
        $this->label = $label;
        $this->loopData = auth()->user()->company?->employee;
        $this->existingId = $existingId;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.auth.employee-list');
    }
}
