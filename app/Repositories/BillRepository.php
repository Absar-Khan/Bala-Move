<?php

namespace App\Repositories;

use App\Dto\BillDto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\Bill;

class BillRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Bill $model)
    {
        $this->_model = $model;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($type)
    {
        if ($type) {
            return $this->_model->where('type', $type)->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BillDto $data)
    {
        $dataArray = $data->toArray();


        $dataResult = $this->add($this->_model, $dataArray);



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
    public function update($id, BillDto $data)
    {
        $result = $this->checkRecord($id);

        $dataArray = $data->toArray();

        $updateData = [];

        if ($data->reminder) {
            $updateData['reminder'] = $data->reminder;
        }
        if ($data->note) {
            $updateData['note'] = $data->note;
        }
        if ($data->tag) {
            $updateData['tag'] = $data->tag;
        }

        if (!empty($updateData) && count($updateData) < count($dataArray)) {
            $result->update($updateData);
            return $result;
        }

        $result->update($dataArray);
        return $result;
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
