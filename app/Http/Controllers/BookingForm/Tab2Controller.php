<?php

namespace App\Http\Controllers\BookingForm;

use App\Dto\BookingForm\Tab2Dto;
use App\Repositories\Tab2Repository;
use App\Http\Requests\Tab2Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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

    public function store(Tab2Request $request, $company_id)
    {
        dd($request->all(), $company_id);
        try {
            $this->_repo->store(Tab2Dto::fromRequest($request->validated()));
            return redirect()->route('create_booking', ['tab' => "3", 'company_id' => $company_id, 'booking_id' => request()->booking_id]);
        } catch (\Throwable $th) {
            dd($th->getMessage());
            return redirect()->back()->with('error', 'Somthing went Wroung');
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

    public function edit($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.edit', compact('data'));
    }

    public function update(Tab2Request $request, $id)
    {
        try {
            $this->_repo->update($id, Tab2Dto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index')->with('success', 'Updated successfully');
        } catch (\Throwable $th) {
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
}
