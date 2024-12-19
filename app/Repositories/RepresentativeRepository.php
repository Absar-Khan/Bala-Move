<?php

namespace App\Repositories;

use App\Dto\RepresentativeDto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\Representative;

class RepresentativeRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Representative $model)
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
    public function store(RepresentativeDto $data)
    {
        $dataArray = $data->toArray();

        for ($i = 0; $i < count($dataArray['represantative']); $i++) {
            $tagArray = [
                'booking_id' => $dataArray['booking_id'],
                'represantative' => $dataArray['represantative'][$i],
            ];

            $this->add($this->_model, $tagArray);
        }

        return $tagArray;

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $relation = null;
        return $this->get_by_column($this->_model, ['booking_id' => $id], $relation);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update($id, RepresentativeDto $data)
    // {
    //     $result = $this->checkRecord($id);

    //     $dataArray = $data->toArray();
    //     $result->update($dataArray);
    // }

    public function update($id, RepresentativeDto $data)
    {
// dd($data);
        $records = $this->get_by_column($this->_model, ['booking_id' => $id]);
// dd($records);
        if ($records->isEmpty()) {
            throw new \Exception('No records found for the given booking_id');
        }

        $dataArray = $data->toArray();
        // dd($dataArray);
        foreach ($records as $index => $record) {
            // Check if the representative value exists and is not empty
            $representativeValue = isset($dataArray['represantative'][$index]) ? $dataArray['represantative'][$index] : null;

            // Update the record with the correct representative value
            $record->update([
                'booking_id' => $dataArray['booking_id'],
                'represantative' => $representativeValue,
            ]);
        }

        return $records->fresh();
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
        dd($id);
        $result = $this->show($id);

        if ($result == null) {
            return null;
        }

        return $result;
    }
}
