<?php

namespace App\View\Components;

use App\Models\Bill;
use App\Models\Company;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class NewBookings extends Component
{
    public $company;
    public $pageTitle;

    /**
     * Create a new component instance.
     */
    public function __construct($pageTitle)
    {
        $receiptId = request()->receiptId;

        if ($receiptId != null) {
            $bill = Bill::whereId($receiptId)->first();

            $companyId = $bill->booking->company->id;
        } else {
            $companyId = request()->company_id;
        }

        $this->pageTitle = $pageTitle;

        $this->company = Company::whereId($companyId)->first();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('auth.pages.bookings.new_bookings.layout');
    }
}
