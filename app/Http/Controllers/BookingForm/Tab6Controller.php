<?php

namespace App\Http\Controllers\BookingForm;

use App\Constants\Constants;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Dto\BookingForm\Tab6Dto;
use App\Http\Requests\Tab6Request;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Repositories\Tab6Repository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Tab6Controller extends Controller
{
    private $_repo = null;
    private $_directory = 'auth.pages.bookings';
    private $_route = 'tab6s';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Tab6Repository $repo)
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
    public function store(Tab6Request $request)
    {
        try {
            $this->_repo->store(Tab6Dto::fromRequest($request->validated()));
            // return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Data Successfully created.');
            if(auth()->check() && auth()->user()->hasRole(Constants::COMPANY))
            {
                return redirect()->route('create_booking', ['tab' => "7", 'company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Data Successfully created.');
            }
            else
            {
            return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Data Successfully created.');
            }

        } catch (\Throwable $th) {
            dd($th);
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

        if ($data == null) {
            abort(404);
        }

        // return view($this->_directory . '.edit', compact('data'));
        return view('auth.pages.bookings.new_bookings.edit_booking.tab6', compact('data', 'company','$booking_id'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(Tab6Request $request, $id)
    {

        try {
            $this->_repo->update($id, Tab6Dto::fromRequest($request->validated()));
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
