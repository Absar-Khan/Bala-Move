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
        return $this->get_by_id($this->_model, $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, RepresentativeDto $data)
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
