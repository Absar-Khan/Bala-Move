<?php

namespace App\Repositories;

use App\Dto\CompanyPolicyDto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\CompanyPolicy;

class CompanyPolicyRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(CompanyPolicy $model)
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
    public function store(CompanyPolicyDto $data)
    {
        $dataArray = $data->toArray();
        $image = $dataArray['image'];

        unset($dataArray['image']);

        $dataResult = $this->add($this->_model, $dataArray);

        if ($image != null) {
            $imageUploaded = $this->uploadFile($image, $this->_imgPath);
            $dataResult->images()->create($imageUploaded);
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

    /**
     * Update the specified resource in storage.
     */
    public function update($id, CompanyPolicyDto $data)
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
    public function getSingleColumn($column)
    {
        return $this->_model->pluck($column)->first();
    }
    public function updateContent(array $data, $column)
    {
        // Convert content array to JSON format
        $data['content'] = json_encode($data['content']);

        // Find the record by company_id
        $record = $this->_model->where('company_id', $data['company_id'])->first();

        if ($record) {
            // Update the existing record
            $record->update([$column => $data['content']]);
        } else {
            // Create a new record
            $this->_model->create([
                'company_id' => $data['company_id'],
                'user_id' => $data['user_id'],
                $column => $data['content'],
            ]);
        }

        return true;
    }
}
