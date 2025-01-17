<?php

namespace App\Repositories;

use App\Dto\BookingForm\Tab2Dto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\Tab2;

class Tab2Repository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Tab2 $model)
    {
        $this->_model = $model;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->get_all($this->_model);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Tab2Dto $data)
    // {
    //     return $this->add($this->_model, $data->toArray());
    // }

    public function store(Tab2Dto $data)
    {
        $dataArray = $data->toArray();

        $existingRecord = $this->_model->where('booking_id', $dataArray['booking_id'])->first();

        if ($existingRecord) {

            $existingRecord->update($dataArray);
            return $existingRecord;
        }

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
    public function update($id, Tab2Dto $data)
    {
        $result = $this->checkRecord($id);

        $dataArray = $data->toArray();

        $records = $this->get_by_column_single($this->_model, ['booking_id' => $id]);
        if (!empty($data->multiple_moving_dates)) {
            $currentDates = $records->multiple_moving_dates ? json_decode($records->multiple_moving_dates, true) : [];

            if (!is_array($currentDates)) {
                $currentDates = [];
            }

            $currentDates[] = $data->multiple_moving_dates;

            $records->multiple_moving_dates = json_encode($currentDates);
            $records->save();
        }
        
        if(isset($result)){
            return $result->update($dataArray);
        }

        if (!isset($records)) {
            return null;
        }


        if (isset($records)) {
            $updateData = [
                'moving_date' => $dataArray['moving_date'],
                'visit_date' => $dataArray['visit_date'],
            ];
            return $records->update($updateData);
        }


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
