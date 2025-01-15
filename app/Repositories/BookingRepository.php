<?php

namespace App\Repositories;

use App\PDF\MyPdf;
use App\Dto\AddCrew;
use App\Dto\AddVehicleDto;
use App\Dto\BookingDto;
use App\Dto\BookingForm\Tab2Dto;
use App\Dto\CancelBookingDto;
use App\Dto\CompleteBookingDto;
use App\Dto\DispatchNoteDto;
use App\Dto\OnsiteDto;
use App\Dto\ReminderDto;
use App\Dto\RepresentativeDto;
use App\Events\BookingCanceledEvent;
use App\Events\BookingConfirmedEvent;
use App\Events\DiscountEvent;
use App\Events\MovingDateUpdated;
use App\Helper\BaseQuery;
use App\Helper\BookingStatus;
use App\Helper\FileUpload;
use App\Models\Booking;
use App\Models\BookingPermission;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Helper\InvalidStageException;
use App\Models\Reminder;
use App\View\Components\AddVehicle;
use Carbon\Carbon;

class BookingRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;
    private $representativeRepository;
    private $tab2Repository;
    private $reminder;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Booking $model, RepresentativeRepository $representativeRepository, Tab2Repository $tab2Repository, ReminderRepository $reminder)
    {
        $this->_model = $model;
        $this->representativeRepository = $representativeRepository;
        $this->tab2Repository = $tab2Repository;
        $this->reminder = $reminder;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($status)
    {
        if ($status == BookingStatus::ALL->value) {
            return $this->get_all($this->_model);
        }

        $columns['status'] = $status;

        return $this->get_by_column($this->_model, $columns);
    }

    public function getSchedule($date)
    {
        if (is_null($date)) {
            $date = now()->format('Y-m-d');
        }

        $confirmBookings = $this->_model
            ->where('status', BookingStatus::CONFIRM->value)
            ->whereHas('tab2', function ($query) use ($date) {
                $query->where('moving_date', $date);
            })
            ->get();

        $alerts = Reminder::with('booking')->whereDate('date', $date)->get();

        $onsiteBoooking = $this->_model
            ->where('status', BookingStatus::ONSITE->value)
            ->whereHas('tab2', function ($query) use ($date) {
                $query->where('visit_date', $date);
            })
            ->get();

        $data = [
            BookingStatus::CONFIRM->value => $confirmBookings,
            BookingStatus::ONSITE->value => $onsiteBoooking,
            'alerts' => $alerts
        ];

        return $data;
    }

    public function getBookingsCountByDate()
    {
        $bookingsCount = [];

        for ($i = -1; $i <= 5; $i++) {
            $date = Carbon::today()->addDays($i);
            $formattedDate = $date->format('Y-m-d');

             $count = $this->_model
            ->where(function ($query) {
                $query->where('status', BookingStatus::CONFIRM->value)
                    ->orWhere('status', BookingStatus::COMPLETED->value);
            })
            ->whereHas('tab2', function ($query) use ($formattedDate) {
                $query->where(function ($subQuery) use ($formattedDate) {
                    $subQuery->where('moving_date', $formattedDate)
                        ->orWhereJsonContains('multiple_moving_dates', $formattedDate);
                });
            })->orWhereDate('completed_at', $formattedDate)
            ->count();


            $statuses = $this->_model
            ->where(function ($query) {
                $query->where('status', BookingStatus::CONFIRM->value)
                    ->orWhere('status', BookingStatus::COMPLETED->value);
            })
            ->whereHas('tab2', function ($query) use ($formattedDate) {
                $query->where(function ($subQuery) use ($formattedDate) {
                    $subQuery->where('moving_date', $formattedDate)
                        ->orWhereJsonContains('multiple_moving_dates', $formattedDate);
                });
            })->orWhereDate('completed_at', $formattedDate)
            ->get();

            if ($statuses->contains('status', BookingStatus::COMPLETED->value)) {
                $status = 'job_completed';
            } elseif ($statuses->contains('status', BookingStatus::CONFIRM->value)) {
                $status = 'confirm';
            }

            $bookingsCount[] = [
                'date' => $date->toDateString(),
                'count' => $count,
                'status' => $status
            ];
        }

        return $bookingsCount;
    }

    public function getConfirmedBookingByDate($date)
    {
        return $this->_model
            ->where(function ($query) {
                $query->where('status', BookingStatus::CONFIRM->value)
                    ->orWhere('status', BookingStatus::COMPLETED->value);
            })
            ->whereHas('tab2', function ($query) use ($date) {
                $query->where(function ($subQuery) use ($date) {
                    $subQuery->where('moving_date', $date)
                        ->orWhereJsonContains('multiple_moving_dates', $date);
                });
            })->orWhereDate('completed_at', $date)
            ->orderBy('created_at', 'asc')
            ->get();
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(BookingDto $data)
    {
        $dataArray = $data->toArray();

        $existingRecord = $this->_model->where('id', $dataArray['booking_id'])->first();

        if ($existingRecord) {
            $existingRecord->update($dataArray);
            return $existingRecord;
        } else {
            return $this->add($this->_model, $dataArray);
        }
    }

    public function add_crew(AddCrew $data)
    {
        $dataArr = $data->toArray();
        $booking = $this->checkRecord($dataArr['booking_id']);

        $booking->crew_name = $dataArr['crew_name'];
        $booking->update();

        return $booking;
    }
    public function add_vehicle_number(AddVehicleDto $data)
    {
        $dataArr = $data->toArray();
        $booking = $this->checkRecord($dataArr['booking_id']);

        $booking->vehicle_number = $dataArr['vehicle_number'];
        $booking->update();

        return $booking;
    }

    public function add_dispatch_note(DispatchNoteDto $data)
    {
        $dataArr = $data->toArray();
        $booking = $this->checkRecord($dataArr['booking_id']);

        $booking->dispatch_note = $dataArr['dispatch_note'];
        $booking->update();

        return $booking;
    }

    public function onsite_store(OnsiteDto $data)
    {
        $dataArr = $data->toArray();
        $dataArr['status'] = BookingStatus::ONSITE->value;

        $booking = $this->store(BookingDto::fromRequest($dataArr));
        $representativeData = [
            'represantative' => isset($dataArr['represantative']) ? $dataArr['represantative'] : null,
            'booking_id' => $booking->id,
        ];
        $representativeDto = RepresentativeDto::fromRequest($representativeData);
        $this->representativeRepository->store($representativeDto);
        $dataArr['moving_date'] = $dataArr['shift_date'];
        $tab2Dto = Tab2Dto::fromRequest($dataArr);

        $booking->tab2()->create($tab2Dto->toArray());

        $reminderDto = ReminderDto::fromRequest($dataArr);
        if ($reminderDto->reminder_date != null && $reminderDto->reminder_note != null) {
            $booking->reminder()->create($reminderDto->toArray());
        }

        return true;
    }

    public function onsite_update(OnsiteDto $data, $id)
    {
        $dataArr = $data->toArray();
        // dd($dataArr);
        $dataArr['status'] = BookingStatus::ONSITE->value;
        $booking = $this->update($id, $data);
        // dd($booking);
        $representativeData = [
            'represantative' => isset($dataArr['represantative']) ? $dataArr['represantative'] : null,
            'booking_id' => $booking->id,
        ];
        $representativeDto = RepresentativeDto::fromRequest($representativeData);
        $representative = $this->representativeRepository->show($id);
        if (isset($representative) && $representative->isNotEmpty()) {
            $updatedRecord = $this->representativeRepository->update($id, $representativeDto);
        } else {
            $this->representativeRepository->store($representativeDto);
        }
        $dataArr['moving_date'] = $dataArr['shift_date'];
        // dd($dataArr);
        $tab2Dto = Tab2Dto::fromRequest($dataArr);

        $updatedRecord = $this->tab2Repository->update($id, $tab2Dto);
        if ($updatedRecord == null) {
            $booking->tab2()->create($tab2Dto->toArray());
        }
        $reminderDto = ReminderDto::fromRequest($dataArr);
        if (isset($reminderDto) && !empty($reminderDto->booking_id)) {
            $updatedRecord = $this->reminder->update($id, $reminderDto);
        } elseif ($reminderDto->reminder_date != null && $reminderDto->reminder_note != null) {
            $booking->reminder()->create($reminderDto->toArray());
        }

        return true;
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return $this->get_by_id($this->_model, $id);
    }
    public function history($id)
    {
        $booking = $this->_model->find($id);

        if (!$booking) {
            return collect();
        }

        $email = $booking->email;
        $phone = $booking->mobile_number;
        $whatsapp = $booking->whatsaap;

        $data = $this->_model->where('email', $email)
        ->orWhere('mobile_number', $phone)
        ->orWhere('whatsaap', $whatsapp)
        ->get();

        return $data;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, $data)
    {
        $result = $this->checkRecord($id);
        $dataArray = $data->toArray();
        $booking = $result->update($dataArray);
        $updatedData = $result->fresh();
        return $updatedData;
    }

    public function change_status($data)
    {
        // dd($data);
        $booking = $this->checkRecord($data['booking_id']);

        $requiredStages = [
            BookingStatus::SAVED->value => 6,
            BookingStatus::QUOTED->value => 7,
            BookingStatus::CONFIRM->value => 8,
            BookingStatus::COMPLETED->value => 10,
        ];

        $statusChange = $data['status_change'];
        if (isset($requiredStages[$statusChange])) {
            $requiredStage['tab'] = $booking->stage + 1;
            $requiredStage['booking_id'] = $booking->id;
            $requiredStage['company_id'] = $booking->company_id;

            if ($booking->stage != $requiredStage['tab'] && $booking->stage != 10) {
                throw new InvalidStageException(
                    "Cannot change status to {$statusChange} unless stage is {$requiredStage['tab']}",
                    $requiredStage
                );
            }
        }
        if ($booking->status === BookingStatus::SAVED->value && $statusChange === BookingStatus::QUOTED->value) {
            // dd($booking->status, $statusChange === BookingStatus::QUOTED->value, $booking->stage);
            throw new InvalidStageException(
                "Cannot change status to QUOTED from SAVED.",
                [
                    'tab' => $booking->stage,
                    'booking_id' => $booking->id,
                    'company_id' => $booking->company_id
                ]
            );
        }
        if ($statusChange === BookingStatus::COMPLETED->value || $statusChange === BookingStatus::CONFIRM->value) {
            if (!in_array($booking->status, [BookingStatus::QUOTED->value, BookingStatus::CONFIRM->value])) {
                throw new InvalidStageException(
                    "Cannot change status to COMPLETED unless the status is QUOTED or CONFIRM.",
                    [
                        'tab' => $booking->stage,
                        'booking_id' => $booking->id,
                        'company_id' => $booking->company_id
                    ]
                );
            }
            if (empty($data['moving_date'])) {
                throw new \InvalidArgumentException("Shifting date (moving_date) is required to change the status to COMPLETED.");
            }
        }

        $booking->status = $statusChange;
        if (isset($data['discount'])) {
            $booking->discount = $data['discount'];
        }

        if ($booking->status === BookingStatus::LOST->value || $booking->status === BookingStatus::BOGUS->value) {
            event(new BookingCanceledEvent($booking));
        }

        if ($booking->status === BookingStatus::COMPLETED->value) {
            $booking->completed_at  = now();
        }

        if ($statusChange === BookingStatus::CONFIRM->value) {
            event(new BookingConfirmedEvent($booking));
        }

        $booking->update();

        if ($booking->status === BookingStatus::ONSITE->value) {
            return [
                'status' => BookingStatus::ONSITE->value,
                'booking' => $booking,
                'id' => $booking->id
            ];
        }
        $tab2 = $booking->tab2;
        if ($tab2) {
            $tab2->update(['moving_date' => $data['moving_date']]);
        } else {
            $booking->tab2()->create(['moving_date' => $data['moving_date']]);
        }
        return $data['moving_date'];
    }

    public function discount($data)
    {
        $booking = $this->checkRecord($data['booking_id']);

        if (isset($data['discount'])) {
            $booking->discount = $data['discount'];
            $booking->update();
            event(new DiscountEvent($booking));
        }
    }

    public function cancel_booking(CancelBookingDto $data)
    {
        $dataArr = $data->toArray();

        return $this->statusUpdate($dataArr['booking_id'], BookingStatus::CONFIRM->value, BookingStatus::QUOTED->value);
    }

    public function complete_booking(CompleteBookingDto $data)
    {
        $dataArr = $data->toArray();

        $booking = $this->statusUpdate($dataArr['booking_id'], BookingStatus::CONFIRM->value, BookingStatus::COMPLETED->value);
        $booking->completed_at = $dataArr['completed_at'];
        $booking->tab2->moving_date = $dataArr['completed_at'];
        $booking->tab2->save();
        return $booking->update();
    }

    public function change_confirm($data)
    {
        return $this->statusUpdate($data['booking_id'], BookingStatus::CONFIRM->value, BookingStatus::COMPLETED->value);
    }

    private function statusUpdate($bookingid, $checkStatus, $updateStatus)
    {
        $booking = $this->checkRecord($bookingid);

        if ($booking->status === $checkStatus) {
            $booking->update(['status' => $updateStatus]);
            return $booking;
        }

        throw new NotFoundHttpException('Booking not found');
    }

    public function store_permission($data)
    {
        $this->checkRecord($data['booking_id']);

        $permissions = !empty($data['permissions']) ? json_encode($data['permissions']) : null;

        $existingRecord = BookingPermission::where('booking_id', $data['booking_id'])->first();

        if ($existingRecord) {
            $existingRecord->update([
                'permissions' => $permissions,
            ]);

            return $existingRecord;
        }
        return BookingPermission::create([
            'booking_id' => $data['booking_id'],
            'permissions' => $permissions,
        ]);
    }


    public function change_date($data)
    {
        $booking = $this->checkRecord($data['booking_id']);

        if (isset($data['moving_date'])) {
            $booking->tab2->moving_date = $data['moving_date'];
            $booking->tab2->save();
            event(new MovingDateUpdated($booking));
        }
    }
    public function change_visit_date($data)
    {
        $booking = $this->checkRecord($data['booking_id']);

        if (isset($data['visit_date'])) {
            $booking->tab2->visit_date = $data['visit_date'];
            $booking->tab2->save();
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // dd($id);
        $result = $this->checkRecord($id);
        return $result->delete();
    }

    private function checkRecord($id)
    {
        $result = $this->show($id);

        if ($result == null) {
            throw new NotFoundHttpException('Booking not found');
        }

        return $result;
    }

    public function convertPdf($id, $pdfDirectory)
    {
        $data = $this->checkRecord($id);

        $pdf = new MyPdf($data);
        $pdf->setHeaderText(['logo' => $data->company->user->profile(), 'name' => $data->company->name, 'address' => 'E-1/7/C-9,Nandanvan Apt,Sec-10,Nerul(W),Navi Mumbai-400706', 'gst' => '27BDEPK1758D1ZP', 'website' =>  $data->company->website, 'email' =>  $data->company->name, 'phone' =>  $data->company->name]);

        $pdf->SetCreator(config('app.name'));
        $pdf->SetAuthor(config('app.name'));
        $pdf->SetTitle('Quotation Report');
        $pdf->SetSubject($data->company->name);

        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        $header_height = $pdf->calculateHeaderHeight();
        $pdf->SetMargins(7, $header_height);
        $pdf->SetFooterMargin(12);

        $totalPages = $pdf->getNumPages();

        for ($i = 1; $i <= $totalPages; $i++) {
            if ($i == $totalPages) {
                $pdf->setTermsCondition(true, "These are the terms and conditions for the document. Please read them carefully.");
            }
        }

        $pdf->AddPage();

        $html = View($pdfDirectory . '.pdf', compact('data'))->render();

        $pdf->WriteHTML($html);

        return $pdf;
    }
}
