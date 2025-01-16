<?php

namespace App\Http\Controllers\BookingForm;

use App\Models\Company;
use Illuminate\Http\Request;
use App\Dto\BookingForm\Tab2Dto;
use App\Http\Requests\Tab2Request;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Repositories\Tab2Repository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Tab2Controller extends Controller
{
    private $_repo = null;
    private $_directory = 'auth.pages.bookings';
    private $_route = 'tab2s';

    public function __construct(Tab2Repository $repo)
    {
        $this->_repo = $repo;
    }

    public function index()
    {
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data'));
    }

    public function create()
    {
        return view($this->_directory . '.create');
    }

    public function store(Tab2Request $request)
    {
        try {
            $this->_repo->store(Tab2Dto::fromRequest($request->validated()));
            return redirect()->route('create_booking', ['tab' => "3", 'company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Shifting Date Successfully created.');;
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function show($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.show', compact('data'));
    }

    public function edit($id,$company_id,$booking_id)
    {
        $company = Company::whereId($company_id)->first();
        $data = $this->_repo->show($id);
        if ($data == null) {
            abort(404);
        }
        return view('auth.pages.bookings.new_bookings.edit_booking.tab2', compact('data','company','booking_id'));
    }

    public function update(Tab2Request $request, $id)
    {
        // dd($request->validated());
        try {
            $this->_repo->update($id, Tab2Dto::fromRequest($request->validated()));

            // return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');
            return back()->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            dd($th);
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }

    public function destroy($id)
    {
        try {
            $this->_repo->destroy($id);
            return redirect()->route($this->_route . '.index')->with('success', 'Deleted successfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }

    public function UpdateMovingDate(Request $request)
    {

    $booking = Booking::findOrFail($request->booking_id);
    $dates = json_decode($booking?->tab2?->multiple_moving_dates, true);

    $dates[$request->date_index] = $request->multiple_moving_dates;

    $booking->tab2->multiple_moving_dates = json_encode($dates);
    $booking->tab2->save();

    return back()->with('success', 'Date updated successfully.');
    }

    public function DeleteMovingDate(Request $request)
    {
        $booking = Booking::findOrFail($request->booking_id);
        $dates = json_decode($booking->tab2->multiple_moving_dates, true);

        unset($dates[$request->date_index]);

        $booking->tab2->multiple_moving_dates = json_encode(array_values($dates));
        $booking->tab2->save();

        return back()->with('success', 'Date deleted successfully.');
    }

}
