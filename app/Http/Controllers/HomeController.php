<?php

namespace App\Http\Controllers;

use App\Helper\BookingStatus;
use App\Models\Booking;
use App\Models\Company;
use App\Repositories\BookingRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    protected $_repo;
    public function __construct(BookingRepository $bookingRepository)
    {
        $this->_repo = $bookingRepository;
        $this->middleware('auth');
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalenquires = $this->_repo->index(BookingStatus::ALL->value)->count();
        $confirmbooking = $this->_repo->index(BookingStatus::CONFIRM->value)->count();
        $onsitebooking = $this->_repo->index(BookingStatus::ONSITE->value)->count();
        $totalemployes=Company::where('user_id',auth()->user()->id)->count();
        $totalcompanies=Company::count();
        return view('auth.pages.dashboard',compact('confirmbooking','onsitebooking','totalenquires','totalemployes','totalcompanies'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
