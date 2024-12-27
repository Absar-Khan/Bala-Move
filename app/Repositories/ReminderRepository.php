<?php

namespace App\Repositories;

use App\Dto\ReminderDto;
use App\Helper\BaseQuery;
use App\Helper\BookingStatus;
use App\Models\Reminder;

class ReminderRepository
{
    use BaseQuery;

    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct()
    {
        $this->_model = new Reminder();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->get_all($this->_model);
    }

    public function store(ReminderDto $data)
    {
        $dataArray = $data->toArray();
        return $this->add($this->_model, $dataArray);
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
    public function update($id, ReminderDto $data)
    {
        // dd($data,$id);
        $result = $this->checkRecord($id);
        // dd($result);
        $records = $this->get_by_column_single($this->_model, ['booking_id' => $id]);
        // dd($records);
        $dataArray = $data->toArray();
        if (isset($records)) {
            $updateData = [
                'date' => $dataArray['date'],
                'note' => $dataArray['note'],
            ];

            return $records->update($updateData);
        }

        return $result->update($dataArray);
    }

    private function checkRecord($id)
    {
        $result = $this->show($id);

        if ($result == null) {
            return null;
        }

        return $result;
    }
    public function getReminderByDate($date)
    {
        return $this->_model
            ->where('status', 'Reminder')
            ->where('date', $date)
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
