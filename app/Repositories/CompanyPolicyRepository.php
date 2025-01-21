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
    public function getAllTerms()
    {
        return $this->_model->with('company')->get();
    }
    public function updateContent(array $data, $column)
    {
        // dd($data);
            $this->_model->create([
                'company_id' => $data['company_id'],
                'user_id' => $data['user_id'],
                $column => $data['content']
            ]);

        return true;
    }
    public function updateterm(array $data, $id)
    {
        $result = $this->show($id);
        $result->user_id=$data['user_id'];
        $result->company_id=$data['company_id'];
        $result->terms_update=$data['terms'];
        $result->terms_update_status=1;
        $result->save();
        return true;
    }
    public function reverseterm($id)
    {
        $result = $this->show($id);
        $result->terms_update_status=0;
        $result->save();
        return true;
    }
}
