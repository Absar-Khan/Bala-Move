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
    // public function store(RepresentativeDto $data)
    // {
    //     $dataArray = $data->toArray();

    //     for ($i = 0; $i < count($dataArray['represantative']); $i++) {
    //         $tagArray = [
    //             'booking_id' => $dataArray['booking_id'],
    //             'represantative' => $dataArray['represantative'][$i],
    //         ];

    //         $this->add($this->_model, $tagArray);
    //     }

    //     return $tagArray;

    // }
    public function store(RepresentativeDto $data)
    {
        $tagArrays = [];
        $dataArray = $data->toArray();
dd($dataArray);
        // Check if 'representative' is empty
        if (empty($dataArray['represantative'])) {
            // Store only booking_id with representative as null
            $tagArray = [
                'booking_id' => $dataArray['booking_id'],
                'represantative' => null,
            ];
            $this->add($this->_model, $tagArray);
            return $tagArray; // Return the single entry
        }

        // Handle cases where 'representative' has values
        foreach ($dataArray['represantative'] as $representative) {
            $tagArray = [
                'booking_id' => $dataArray['booking_id'],
                'represantative' => $representative,
            ];
            $this->add($this->_model, $tagArray);
            $tagArrays[] = $tagArray;
        }

        return $tagArrays;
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
        $records = $this->get_by_column($this->_model, ['booking_id' => $id]);
        if ($records->isEmpty()) {
            throw new \Exception('No records found for the given booking_id');
        }

        $dataArray = $data->toArray();
        if (empty($dataArray['represantative'])) {
            foreach ($records as $record) {
                $record->update([
                    'booking_id' => $dataArray['booking_id'],
                    'represantative' => null,
                ]);
            }
        } else {
            foreach ($records as $index => $record) {
                $representativeValue = $dataArray['represantative'][$index] ?? null;
                $record->update([
                    'booking_id' => $dataArray['booking_id'],
                    'represantative' => $representativeValue,
                ]);
            }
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
