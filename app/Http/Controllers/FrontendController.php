<?php

namespace App\Http\Controllers;

use App\Dto\BookingDto;
use App\Http\Requests\BookingRequest;
use App\Models\Company;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        return view('site.welcome');
    }

    public function about()
    {
        return view('site.about');
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function bookdemo()
    {
        return view('site.bookdemo');
    }

    public function create_booking($tab, $company_id)
    {

        try {
            $company = Company::whereId($company_id)->first();

            if (is_null($company)) {
                abort(404);
            }

            $tab = "tab" . $tab;

            return view('auth.pages.bookings.new_bookings.' . $tab, compact('company'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }

    public function store_tab1(BookingRequest $request){
        // data stored in booking table

        return redirect()->route('booking.create', ['company-id' => $request->company_id, 'tab' => '2']);
    }

    public function store_tab2(BookingRequest $request){
        // data stored in booking table

        return redirect()->route('booking.create', ['company-id' => $request->company_id, 'tab' => '3']);
    }


    public function success(){
        return view('auth.pages.bookings.success');
    }
}
