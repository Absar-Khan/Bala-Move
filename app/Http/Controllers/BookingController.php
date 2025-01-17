<?php

namespace App\Http\Controllers;

use App\Dto\AddCrew;
use App\Dto\AddVehicleDto;
use App\Http\Requests\AddVehicleRequest;
use App\Notifications\ShareBookingWhatsApp;
use App\Dto\BookingDto;
use App\Dto\CancelBookingDto;
use App\Dto\CompleteBookingDto;
use App\Dto\DispatchNoteDto;
use App\Dto\OnsiteDto;
use App\Events\ShareBillDetail;
use App\Events\ShareWithCustomer;
use App\Events\ShareWithTeam;
use App\Helper\BookingStatus;
use App\Helper\InvalidStageException;
use App\Repositories\BookingRepository;
use App\Http\Requests\BookingRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddCrewRequest;
use App\Http\Requests\AddDispatchNoteRequest;
use App\Http\Requests\BookingPermissionRequest;
use App\Http\Requests\CacnelBookingRequest;
use App\Http\Requests\ChangeBookingStatusRequest;
use App\Http\Requests\CompleteBookingRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\DiscountBookingRequest;
use App\Http\Requests\OnsiteCreateRequest;
use App\Http\Requests\ShareWithCustomerRequest;
use App\Http\Requests\Tab2Request;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BookingController extends Controller
{
    private $_repo = null;
    private $_directory = 'auth.pages.bookings';
    private $_preview = 'auth.pages.bookings.new_bookings';
    private $_route = 'bookings';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(BookingRepository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($booking)
    {
        try {
            $data['all'] = $this->_repo->index($booking);
            return view($this->_directory . '.index', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
        }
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

    public function BookingHistory($id)
    {
        $data = $this->_repo->history($id);
        return view($this->_directory . '.booking_history', compact('data'));
    }

    public function confirm_bookings()
    {
        try {
            $data['all'] = $this->_repo->getBookingsCountByDate();
            // dd($data['all']);
            $bookingsCount = $this->_repo->getBookingsCountByDate();
            // dd($bookingsCount);
            return view($this->_directory . '.confirm_bookings', compact('data', 'bookingsCount'));
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
        }
    }

    public function confirm_bookings_date($date)
    {
        try {
            $data['all'] = $this->_repo->getConfirmedBookingByDate($date);
            // dd($data['all']);
            return view($this->_directory . '.confirm_bookings_date', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
        }
    }

    public function onsite_bookings()
    {
        try {
            $data['all'] = $this->_repo->index(BookingStatus::ONSITE);
            return view($this->_directory . '.onsite', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
        }
    }

    public function onsite_create()
    {
        return view($this->_directory . '.onsite_create');
    }


    public function onsite_store(OnsiteCreateRequest $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->onsite_store(OnsiteDto::fromRequest($request->validated()));
            return redirect()->route($this->_route . '.onsite')->with('success', 'Onsite form created');
        } catch (\Throwable $th) {
            // dd($th);
            return redirect()->route($this->_route . '.onsite')->with('error', 'Something went wrong..');
        }
    }

    public function onsite_edit($id)
    {
        $data = $this->_repo->show($id);

        $selectedRepresentativeIds = $data?->representatives->pluck('id')->toArray();


        if ($data == null) {
            abort(404);
        }

        return view('auth.pages.bookings.onsite_edit', compact('data', 'selectedRepresentativeIds'));
    }
    public function onsite_update(OnsiteCreateRequest $request, $id)
    {
        // dd($request->validated());
        try {
            $this->_repo->onsite_update(OnsiteDto::fromRequest($request->validated()), $id);
            return redirect()->route($this->_route . '.onsite')->with('success', 'Onsite form Updated');
        } catch (\Throwable $th) {
            dd($th);
            return redirect()->route($this->_route . '.onsite')->with('error', 'Something went wrong..');
        }
    }
    public function change_status(ChangeBookingStatusRequest $request)
    {
        try {

            $result=$this->_repo->change_status($request->validated());
            if (isset($result['status']) && $result['status'] === BookingStatus::ONSITE->value) {
                return redirect()->route('bookings.onsite_edit', ['id' => $result['id']]);
            }
            // return response()->json([
            //     'update_date' => $date
            // ]);
            return redirect()->back()->with('success', 'Status updated');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', $message);
            } elseif ($th instanceof InvalidStageException) {
                $requiredStage = $th->getRequiredStage();
                $message = $th->getMessage();
                return redirect()->route("create_booking", $requiredStage)->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong..');
            }
        }
    }

    public function discount(DiscountBookingRequest $request)
    {
        try {
            $this->_repo->discount($request->validated());
            return redirect()->back()->with('success', 'Discount updated');
        } catch (\Throwable $th) {
            return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
        }
    }

    public function change_confirm(ConfirmBookingRequest $request)
    {
        try {
            $this->_repo->change_confirm($request->validated());
            return response()->json('Updated', 200);
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return response()->json($message, 400);
            } else {
                return response()->json('Something went wrong..', 400);
            }
        }
    }

    public function change_date(Tab2Request $request)
    {
        try {
            $this->_repo->change_date($request->validated());
            return redirect()->back()->with('success', 'Date updated successfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', $message);
            } elseif ($th instanceof InvalidStageException) {
                $requiredStage = $th->getRequiredStage();
                return redirect()->route("create_booking", $requiredStage)->with('error', $th->getMessage());
            } else {
                return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong.');
            }
        }
    }

    public function change_visit_date(Tab2Request $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->change_visit_date($request->validated());
            return redirect()->back()->with('success', 'Visit Date updated successfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();
                return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', $message);
            } elseif ($th instanceof InvalidStageException) {
                $requiredStage = $th->getRequiredStage();
                return redirect()->route("create_booking", $requiredStage)->with('error', $th->getMessage());
            } else {
                return redirect()->route($this->_route . '.index', BookingStatus::NEW)->with('error', 'Something went wrong.');
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(BookingRequest $request, $company_id)
    {
        try {
            $bookingId = $this->_repo->store(BookingDto::fromRequest($request->validated()));
            return redirect()->route('create_booking', ['tab' => '2', 'company_id' => $company_id, 'booking_id' => $bookingId->id])->with('success', 'Booking successfully created.');
        } catch (\Throwable $th) {
            return redirect()->route('create_booking', ['tab' => "1", 'company_id' => $company_id])->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function add_crew(AddCrewRequest $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->add_crew(AddCrew::fromRequest($request->validated()));
            return redirect()->back()->with('success', 'Crew successfully created.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    public function add_vehicle_number(AddVehicleRequest $request)
    {
        // dd($request->validated());
        try {
            $this->_repo->add_vehicle_number(AddVehicleDto::fromRequest($request->validated()));
            return redirect()->back()->with('success', 'vehicle number successfully created.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function add_dispatch_note(AddDispatchNoteRequest $request)
    {
        try {
            $this->_repo->add_dispatch_note(DispatchNoteDto::fromRequest($request->validated()));
            return redirect()->back()->with('success', 'Booking successfully created.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function cancel_booking(CacnelBookingRequest $request)
    {
        try {
            $this->_repo->cancel_booking(CancelBookingDto::fromRequest($request->validated()));
            return back()->with('success', 'Booking canceled');
        } catch (\Throwable $th) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function complete_booking(CompleteBookingRequest $request)
    {
        try {
            $this->_repo->complete_booking(CompleteBookingDto::fromRequest($request->validated()));
            return back()->with('success', 'Booking Completed');
        } catch (\Throwable $th) {
            return back()->with('error', 'Something went wrong. Please try again.');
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
    public function booking_show($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            return response()->json(['error' => 'Booking not found'], 404);
        }
        return response()->json([
            'name' => $data?->name,
            'move_from' => $data?->from,
            'move_to' => $data?->to,
            'shifting_date' => $data?->tab2?->moving_date ? \Carbon\Carbon::parse($data->tab2->moving_date)->format('d-m-Y') : null,
            'mobile_number' => $data?->mobile_number,
            'from_address' =>  is_array($data?->tab4?->full_address_from)
            ? ( $data?->tab4?->full_address_from[0])
            : null,
            'to_address' =>  is_array($data?->tab5?->full_address_to)
            ? ( $data?->tab5?->full_address_to[0])
            : null,
            'email' => $data?->email,
            'vehicle_number' => $data?->vehicle_number,
            'lr_number'=>$data?->lr_number?->lr_number

        ]);
    }

    public function preview($company_id, $id)
    {
        $company = Company::whereId($company_id)->first();
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        // Decode JSON fields
        $data->services = json_decode($data->services, true);
        $data->amounts = json_decode($data->amounts, true);
        $data->quantities = json_decode($data->quantities, true);
        $data->notes = json_decode($data->notes, true);
        return view($this->_preview . '.preview6tab', compact('data', 'company'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $company_id)
    {
        $company = Company::whereId($company_id)->first();
        $data = $this->_repo->show($id);
        if ($data == null) {
            abort(404);
        }

        return view('auth.pages.bookings.new_bookings.edit_booking.tab1', compact('data', 'company'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(BookingRequest $request, $id)
    {
        try {
            $this->_repo->update($id, BookingDto::fromRequest($request->validated()));
            return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage();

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
            return redirect()->back()->with('success', 'Deleted succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->back()->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }
    public function shareDetailOnEmail(ShareWithCustomerRequest $request,$id)
    {
        // dd($request->all(),$id);
        try {
            $booking= $this->_repo->show($request->booking_id);
            $shareOption = $request->share_option_customer;
            if ($shareOption == 'email') {
                if ($request->type === 'team') {
                    event(new ShareWithTeam($booking));
                } elseif ($request->type === 'bill' || $request->type === 'moneyreceipt' || $request->type === 'carcondition'||$request->type === 'invoice'||$request->type === 'bilty') {
                    event(new ShareBillDetail($booking, $request->type,$id));
                } else {
                    event(new ShareWithCustomer($booking));
                }
                return redirect()->back()->with('success', 'Booking shared successfully via email');
            } elseif ($shareOption == 'whatsapp') {
                $booking->notify(new ShareBookingWhatsApp($booking));
                return redirect()->back()->with('success', 'Booking shared successfully via WhatsApp');
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    public function shareWithCustomer(ShareWithCustomerRequest $request)
    {
        try {
            $booking = $this->_repo->show($request->booking_id);
            $shareOption = $request->share_option_customer;
            if ($shareOption == 'email') {
                if ($request->type === 'team') {

                    event(new ShareWithTeam($booking));
                } elseif ($request->type === 'bill' || $request->type === 'moneyreceipt' || $request->type === 'carcondition'||$request->type === 'invoice'||$request->type === 'bilty') {
                    event(new ShareBillDetail($booking, $request->type));
                } else {
                    event(new ShareWithCustomer($booking));
                }
                return redirect()->back()->with('success', 'Booking shared successfully via email');
            } elseif ($shareOption == 'whatsapp') {
                $booking->notify(new ShareBookingWhatsApp($booking));
                return redirect()->back()->with('success', 'Booking shared successfully via WhatsApp');
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
    public function storePermissions(BookingPermissionRequest $request)
    {
        try {
            $this->_repo->store_permission($request->validated());
            return response()->json(['success' => true]);
        } catch (\Exception $td) {
            Log::error('Error storing permissions: ' . $td->getMessage());
            return response()->json(['success' => false, 'message' => 'There was an error processing the request.'], 500);
        }
    }
    public function preview_booking($id)
    {
        try {
            $data = $this->_repo->show($id);
            return view('auth.pages.bookings.preview', compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route('welcome')->with('error', 'Something went wrong..');
        }
    }

}
