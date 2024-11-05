<?php

namespace App\Repositories;

use App\Constants\Constants;
use App\Dto\BookingDto;
use App\Dto\BookingForm\Tab2Dto;
use App\Dto\OnsiteDto;
use App\Dto\ReminderDto;
use App\Helper\BaseQuery;
use App\Helper\BookingStatus;
use App\Helper\FileUpload;
use App\Models\Booking;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Helper\InvalidStageException;
use App\Models\Reminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Booking $model)
    {
        $this->_model = $model;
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
        if (auth()->user()->hasRole(Constants::COMPANY)) {
            $columns['company_id'] = auth()->user()->company_id;
        }

        return $this->get_by_column($this->_model, $columns);
    }

    public function getSchedule($date)
    {
        if (is_null($date)) {
            $date = now()->format('Y-m-d');
        }

        $bookings = $this->_model->whereDate('created_at', $date)
            ->whereIn('status', [BookingStatus::CONFIRM->value, BookingStatus::ONSITE->value])
            ->get()
            ->groupBy('status');

        $alerts = Reminder::with('booking')->whereDate('date', $date)->get();

        $data = [
            BookingStatus::CONFIRM->value => $bookings->get(BookingStatus::CONFIRM->value, collect()),
            BookingStatus::ONSITE->value => $bookings->get(BookingStatus::ONSITE->value, collect()),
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
                ->where('status', BookingStatus::CONFIRM->value)
                ->whereHas('tab2', function($query) use ($formattedDate){
                    $query->where('moving_date', $formattedDate);
                })
                ->count();
    
            
            $bookingsCount[] = [
                'date' => $date->toDateString(),
                'count' => $count
            ];
        }
    
        return $bookingsCount;
    }
    // public function getBookingsCountByDate()
    // {
    //     $startDate = now()->subDays(6)->startOfDay();
    //     $endDate = now()->endOfDay();

    //     return $this->_model
    //         ->whereBetween('created_at', [$startDate, $endDate])
    //         ->where('status', BookingStatus::CONFIRM->value)
    //         ->select(DB::raw('DATE(created_at) as booking_date'))
    //         ->selectRaw('COUNT(*) as booking_count')
    //         ->groupBy('booking_date')
    //         ->orderBy('booking_date', 'asc')
    //         ->get()
    //         ->map(function ($item) {
    //             return [
    //                 'date' => $item->booking_date,
    //                 'count' => $item->booking_count,
    //             ];
    //         });
    // }

    public function getConfirmedBookingByDate($date)
    {
        return $this->_model
            ->whereDate('created_at', $date) // Filters bookings by the specified date
            ->where('status', BookingStatus::CONFIRM) // Only confirmed bookings
            ->orderBy('created_at', 'asc') // Sort by time within the date
            ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BookingDto $data)
    {
        return $this->add($this->_model, $data->toArray());
    }

    public function onsite_store(OnsiteDto $data)
    {
        $dataArr = $data->toArray();
        $dataArr['status'] = BookingStatus::ONSITE->value;

        $booking = $this->store(BookingDto::fromRequest($dataArr));

        $dataArr['moving_date'] = $dataArr['shift_date'];
        $tab2Dto = Tab2Dto::fromRequest($dataArr);

        $booking->tab2()->create($tab2Dto->toArray());

        $reminderDto = ReminderDto::fromRequest($dataArr);
        $booking->reminder()->create($reminderDto->toArray());

        return true;
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return $this->get_by_id($this->_model, $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, BookingDto $data)
    {
        $result = $this->checkRecord($id);

        $dataArray = $data->toArray();

        return $result->update($dataArray);
    }

    public function change_status($data)
    {
        $booking = $this->show($data['booking_id']);

        if ($booking == null) {
            throw new NotFoundHttpException('Booking not found');
        }

        $requiredStages = [
            BookingStatus::SAVED->value => 6,
            BookingStatus::QUOTED->value => 7,
            BookingStatus::CONFIRM->value => 8,
            BookingStatus::COMPLETED->value => 11,
        ];

        $statusChange = $data['status_change'];

        if (isset($requiredStages[$statusChange])) {
            $requiredStage['tab'] = $booking->stage + 1;
            $requiredStage['booking_id'] = $booking->id;
            $requiredStage['company_id'] = $booking->company_id;

            if ($booking->stage != $requiredStage['tab']) {
                throw new InvalidStageException(
                    "Cannot change status to {$statusChange} unless stage is {$requiredStage['tab']}",
                    $requiredStage
                );
            }
        }

        $booking->status = $statusChange;
        $booking->update();

        return true;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $result = $this->checkRecord($id);
        return $result->delete();
    }

    private function checkRecord($id)
    {
        $result = $this->show($id);

        if ($result == null) {
            return null;
        }

        return $result;
    }
}
