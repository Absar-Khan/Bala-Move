<?php

namespace App\Http\Controllers;

use App\Dto\ReminderDto;
use App\Helper\BookingStatus;
use App\Http\Requests\ReminderRequest;
use App\Repositories\ReminderRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ReminderController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/reminder';
    private $_route = 'reminder';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(ReminderRepository $repo)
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

        $reminder = $this->_repo->index();
        return view($this->_directory . '.all', compact('reminder'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($booking_id = null)
    {
        return view($this->_directory . '.create', compact('booking_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ReminderRequest $request)
    {
        // dd($request->all());
        try {
            $this->_repo->store(ReminderDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index')->with('success', 'Successfully created.');
        } catch (\Throwable $th) {
            // dd($th);
            return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(ReminderRequest $request, $id)
    {
        try {
            $this->_repo->update($id, ReminderDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.index')->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }
    public function confirm_reminder_date($date)
    {
        try {
            $reminder = $this->_repo->getReminderByDate($date);
            return view($this->_directory . '.all', compact('reminder'));
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
        }
    }
}
