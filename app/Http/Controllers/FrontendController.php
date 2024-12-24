<?php

namespace App\Http\Controllers;

use App\Dto\BookingDto;
use App\Events\SubmitQuotedForm;
use App\Helper\BookingStatus;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\BookingPermission;
use App\Models\Company;
use App\Repositories\BookingRepository;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    protected $_repo;
    public function __construct(BookingRepository $bookingRepository)
    {
        $this->_repo = $bookingRepository;
    }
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

    public function create_booking($tab, $company_id, $booking_id = null)
    {
        try {
            $company = Company::whereId($company_id)->first();

            if (is_null($company)) {
                abort(404);
            }
            if ($tab == 10 && $booking_id) {
                $booking = Booking::with('tab9')->findOrFail($booking_id);
                $bookingDataTab9 = $booking->tab9;
            } else {

                // $booking =  Booking::with([
                //     'tab2' => function ($query) {
                //         $query->latest();
                //     }
                // ])->findOrFail($booking_id);
                $booking = $this->_repo->show($booking_id);
                $bookingDataTab9 = null;

            }

            $tab = "tab" . $tab;

            return view('auth.pages.bookings.new_bookings.' . $tab, compact('company', 'bookingDataTab9', 'booking'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }

    public function success($booking_id=null)
    {
        $data = $this->_repo->show($booking_id);

        if ($data == null) {
            abort(404);
        }
        if ($data?->tab10?->save_or_quote == BookingStatus::QUOTED->value) {
            event(new SubmitQuotedForm($data));
        }
        return view('auth.pages.bookings.success',compact('data'));
    }

    public function booking_search($search)
    {
        try {
            if (stripos($search, 'sofa') !== false || stripos($search, 'Settee') !== false || stripos($search, 'Setty') !== false) {
                $subtab = 1;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'bed') !== false || stripos($search, 'Diwan') !== false || stripos($search, 'cot') !== false || stripos($search, 'Cradle') !== false) {
                $subtab = 2;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'mattress ') !== false) {
                $subtab = 3;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'almirah') !== false || stripos($search, 'drawer') !== false || stripos($search, 'wardrobe') !== false) {
                $subtab = 4;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'chair') !== false || stripos($search, 'Bench') !== false || stripos($search, 'Bean Bag') !== false) {
                $subtab = 5;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'Table') !== false) {
                $subtab = 6;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'trolley') !== false || stripos($search, 'Wall unit') !== false || stripos($search, 'Crockery') !== false || stripos($search, 'Showcase') !== false || stripos($search, 'mandir') !== false || stripos($search, 'Shoe rack') !== false || stripos($search, 'Bar Unit') !== false || stripos($search, 'Mirror') !== false || stripos($search, 'Corner stand') !== false || stripos($search, 'File Rack') !== false) {
                $subtab = 7;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'tv') !== false) {
                $subtab = 8;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'fridge') !== false) {
                $subtab = 9;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'ac') !== false || stripos($search, 'cooler') !== false || stripos($search, 'fan') !== false) {
                $subtab = 10;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'computer') !== false || stripos($search, 'printer') !== false) {
                $subtab = 11;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'Swing Machine') !== false || stripos($search, 'Vaccum Cleaner') !== false || stripos($search, 'Lamp') !== false || stripos($search, 'Iron Board') !== false || stripos($search, 'Dish Antenna') !== false || stripos($search, 'Decorative Items') !== false || stripos($search, 'Mirror Big') !== false || stripos($search, 'Ladder') !== false) {
                $subtab = 12;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'Washing Machine') !== false || stripos($search, 'Bucket') !== false || stripos($search, 'Tub') !== false || stripos($search, 'Geyser') !== false || stripos($search, 'Bath Tub') !== false || stripos($search, 'Water Drum') !== false) {
                $subtab = 13;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'Kitchen') !== false || stripos($search, 'Gas') !== false || stripos($search, 'Cooking') !== false || stripos($search, 'Microwave') !== false || stripos($search, 'Water Purifier') !== false || stripos($search, 'Exhaust') !== false || stripos($search, 'Chimney') !== false) {
                $subtab = 14;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'box') !== false || stripos($search, 'bag') !== false || stripos($search, 'trunk') !== false || stripos($search, 'cartoon') !== false) {
                $subtab = 15;
                return redirect()->back()->with('subtab', $subtab);
            } elseif (stripos($search, 'gym') !== false || stripos($search, 'vehicle') !== false || stripos($search, 'music') !== false || stripos($search, 'plants') !== false || stripos($search, 'battery') !== false) {
                $subtab = 16;
                return redirect()->back()->with('subtab', $subtab);
            } else {
                return redirect()->back();
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
    public function details($id)
    {
        try {
            $data = $this->_repo->show($id);


            if (!$data) {
                return redirect()->route('welcome')->with('error', 'Booking not found');
            }
            return view('auth.pages.bookings.details', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }
    public function bill_details($type, $id, $booking_type)
    {
        try {
            $data = $this->_repo->show($id);
            if (!$data) {
                return redirect()->route('welcome')->with('error', 'Booking not found');
            }
            if($type=='moneyreceipt')
            {
            return view('share_pdf.money-receipt-pdf', compact('data', 'type', 'booking_type'));
            }
            return view('share_pdf.bill-pdf', compact('data', 'type', 'booking_type'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }
    public function car_condition_details($id)
    {
        // dd($id);
        try {
            $data = $this->_repo->show($id);
            if (!$data) {
                return redirect()->route('welcome')->with('error', 'Booking not found');
            }

            return view('share_pdf.car-condition', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }

    public function team_details($id)
    {
        try {
            $data = $this->_repo->show($id);

            $permissions = BookingPermission::where('booking_id', $id)->first();
            // dd($permissions);
            if (!$data) {
                return redirect()->route('welcome')->with('error', 'Booking not found');
            }
            return view('auth.pages.bookings.team_details', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }

}
