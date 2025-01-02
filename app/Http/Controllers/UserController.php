<?php

namespace App\Http\Controllers;

use App\Dto\DefaultValueDto;
use App\Dto\UserDto;
use App\Http\Requests\DefaultValueRequest;
use App\Models\DefaultValue;
use App\Repositories\UserRepository;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReminderRequest;
use Illuminate\Http\Request;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Models\Booking;
use App\Models\Reminder;
use App\Repositories\BookingRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth/pages/profile';
    private $_route = 'users';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(UserRepository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function editprofile()
    {
        $data = Auth::user();
        $numbers=json_decode($data->number,true);
        return view($this->_directory . '.my_profile', compact('data','numbers'));
    }

    /**
     * Update My profile.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function updatemyprofile(UpdateProfileRequest $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->update(Auth::id(), UserDto::fromRequest($request->validated()));
            return redirect()->route('myprofile')->with('success', 'Profile Updated succesfully');
        } catch (\Throwable $th) {
            // dd($th);
            $message = $th->getMessage();
            // dd($th);
            if ($th instanceof NotFoundHttpException) {
                return redirect()->route('myprofile')->with('error', $message);
            } else {
                return redirect()->route('myprofile')->with('error', 'Something went wrong..');
            }
        }
    }

    public function discount_setting()
    {
        $value = DefaultValue::first();
        return view($this->_directory . '.discount_setting', compact('value'));
    }

    public function date_discount_setting()
    {
        return view($this->_directory . '.discount_date');
    }

    public function schedule($date = null)
    {
        $bookingRepo = app(BookingRepository::class);
        $bookings = $bookingRepo->getSchedule($date);

        return view($this->_directory . '.schedule', compact('bookings'));
    }

    public function reminder_create()
    {
        return view($this->_directory . '.reminder_create');
    }

    public function reminder_store(ReminderRequest $request)
    {
        dd($request->all());
    }
    public function start_value(DefaultValueRequest $request)
    {
        // dd($request->all());
        $this->_repo->start_value(DefaultValueDto::fromRequest($request->validated()));
        return back()->with('success', 'Successfully created.');
    }
}
