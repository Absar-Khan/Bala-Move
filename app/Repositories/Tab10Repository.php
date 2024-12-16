<?php

namespace App\Repositories;

use App\Dto\BookingForm\Tab10Dto;
use App\Helper\BaseQuery;
use App\Helper\BookingStatus;
use App\Helper\FileUpload;
use App\Models\Tab10;

class Tab10Repository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Tab10 $model)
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
    // public function store(Tab10Dto $data)
    // {
    //     $dataArray = $data->toArray();
    //     $dataResult = $this->add($this->_model, $dataArray);
    //     if ($dataArray['save_or_quote'] === 'save') {
    //         $dataResult->booking->update(['status' => BookingStatus::SAVED->value]);
    //     } elseif ($dataArray['save_or_quote'] === 'quote') {
    //         $dataResult->booking->update(['status' => BookingStatus::QUOTED->value]);
    //     }

    //     return true;
    // }

    public function store(Tab10Dto $data)
    {
        // dd($data);
        $dataArray = $data->toArray();

        $existingRecord = $this->_model->where('booking_id', $dataArray['booking_id'])->first();

        if ($existingRecord) {
            if ($existingRecord->save_or_quote === BookingStatus::SAVED->value) {
                $existingRecord->update(['save_or_quote' => 'saved', 'quoted' => null]);
            }

            $existingRecord->update($dataArray);
            $dataResult = $existingRecord;
        } else {
            $dataResult = $this->add($this->_model, $dataArray);
        }
        if ($dataArray['save_or_quote'] === BookingStatus::SAVED->value) {
            $dataResult->booking->update(['status' => BookingStatus::SAVED->value]);
        } elseif ($dataArray['save_or_quote'] === BookingStatus::QUOTED->value) {
            $dataResult->booking->update(['status' => BookingStatus::QUOTED->value]);
        }

        return $dataResult;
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
    public function update($id, Tab10Dto $data)
    {
        $result = $this->checkRecord($id);

        $dataArray = $data->toArray();
        return $result->update($dataArray);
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
