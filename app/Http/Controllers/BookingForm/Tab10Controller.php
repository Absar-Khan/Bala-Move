<?php

namespace App\Http\Controllers\BookingForm;

use App\Models\Company;
use Illuminate\Http\Request;
use App\Dto\BookingForm\Tab10Dto;
use App\Http\Requests\Tab10Request;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Repositories\Tab10Repository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Tab10Controller extends Controller
{
    private $_repo = null;
    private $_directory = '{{directory_name}}';
    private $_route = 'tab10s';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Tab10Repository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->_directory . '.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Tab10Request $request)
    {
        try {
            $this->_repo->store(Tab10Dto::fromRequest($request->validated()));
            return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');

        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id,$company_id,$booking_id)
    {
        $company = Company::whereId($company_id)->first();
        $data = $this->_repo->show($id);

        if ( $booking_id) {
            $booking = Booking::with('tab10')->findOrFail($booking_id);
            $bookingDataTab10 = $booking->tab10;
        } else {
            $bookingDataTab10 = null;
        }
    //    dd($bookingDataTab10);


        if ($data == null) {
            abort(404);
        }

        // return view($this->_directory . '.edit', compact('data'));
        return view('auth.pages.bookings.new_bookings.edit_booking.tab10', compact('data', 'company','booking_id','bookingDataTab10'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(Tab10Request $request, $id)
    {
        try {
            $this->_repo->update($id, Tab10Dto::fromRequest($request->validated()));
            // return redirect()->route($this->_route . '.index')->with('success', 'Updated succesfully');
            return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $this->_repo->destroy($id);
            return redirect()->route($this->_route . '.index')->with('success', 'Deleted succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }
}
