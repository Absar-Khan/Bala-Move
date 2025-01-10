<?php

namespace App\Repositories;

use App\Constants\Constants;
use App\Dto\BiltyDto;
use App\Dto\SignatureDto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\Bilty;
use Illuminate\Support\Facades\Request;

class BiltyRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'BiltySignature/Signature';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Bilty $model)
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
    public function store(BiltyDto $data)
    {
        $Freight = $data?->freight ?? 0;
        $loading = $data?->loading ?? 0;
        $unloading = $data?->unloading ?? 0;
        $packing = $data?->packing ?? 0;
        $gst = $data?->gst_charge ?? 0;
        $others = $data?->other_charges ?? 0;
        $total = $Freight + $loading + $unloading + $packing + $gst + $others;

        $dataArray = $data->toArray();
        $dataArray['total']=$total;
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
    public function update($id, BiltyDto $data)
    {
        $result = $this->checkRecord($id);
        $dataArray = $data->toArray();

        $updateData = [];

        if ($data->reminder) {
            $updateData['reminder'] = $data->reminder;
        }

        if ($data->tag) {
            $updateData['tag'] = $data->tag;
        }
        if ($data->car_condition_number) {
            $updateData['car_condition_number'] = $data->car_condition_number;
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
    public function uploadSignature($id, SignatureDto $data)
    {
        $dataResult = $this->checkRecord($id);
        $dataArray = $data->toArray();

        if (isset($dataArray['file'])) {

            $existingImage = $dataResult->file()->first();

            if ($existingImage) {
                $this->deleteFile($existingImage->path);
                $existingImage->delete();
            }
            $profileUpload = $this->uploadFile($dataArray['file'], $this->_imgPath);
            $profileUpload['type'] = Constants::THUMBNAILTYPE;
            $dataResult->file()->create($profileUpload);
        }
    }
}
