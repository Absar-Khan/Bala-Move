<?php

namespace App\Repositories;

use App\Dto\BillDto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\Bill;
use App\Models\Bilty;
use Illuminate\Support\Collection;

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
        $freight = $data->freight_value ?? 0;
        $packing = $data->packing_value ?? 0;
        $loading = $data->loading_value ?? 0;
        $unloading = $data->unloading_value ?? 0;
        $unpacking = $data->unpacking_value ?? 0;
        $insurance = $data->insurance_value ?? 0;
        $storage = $data->storage_value ?? 0;
        $car = $data->car_value ?? 0;

        $subtotal = $freight + $packing + $loading + $unloading + $unpacking + $insurance + $storage + $car;

        $gstPercentage = $data->gst_percentage ?? 0;
        $gstAmount = ($subtotal * $gstPercentage) / 100;

        $total = $subtotal;

        if ($data->gst_visibility === 'exclude') {
            $total = $subtotal + $gstAmount;
        } elseif ($data->gst_visibility === 'include') {
            $subtotal = $subtotal;
        } else {
            $total = $subtotal;
        }

        $dataArray = $data->toArray();
        $dataArray['subtotal'] = $subtotal;
        $dataArray['total'] = $total;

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
    /**
     * Update the specified resource in storage.
     */
    public function update($id, BillDto $data)
    {
        $result = $this->checkRecord($id);

        $freight = $data->freight_value ?? 0;
        $packing = $data->packing_value ?? 0;
        $loading = $data->loading_value ?? 0;
        $unloading = $data->unloading_value ?? 0;
        $unpacking = $data->unpacking_value ?? 0;
        $insurance = $data->insurance_value ?? 0;
        $storage = $data->storage_value ?? 0;
        $car = $data->car_value ?? 0;

        $subtotal = $freight + $packing + $loading + $unloading + $unpacking + $insurance + $storage + $car;

        $gstPercentage = $data->gst_percentage ?? 0;
        $gstAmount = ($subtotal * $gstPercentage) / 100;

        $total = $subtotal;

        if ($data->gst_visibility === 'exclude') {
            $total = $subtotal + $gstAmount;
        } elseif ($data->gst_visibility === 'include') {
            $subtotal = $subtotal;
        } else {
            $total = $subtotal;
        }

        $dataArray = $data->toArray();
        $dataArray['subtotal'] = $subtotal;
        $dataArray['total'] = $total;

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

        $updateData = array_merge($dataArray, $updateData);

        $result->update($updateData);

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
    public function getRecordsByDateRangeAndType($type, $startDate, $endDate): Collection
    {
        if($type=='bilty')
        {
            return Bilty::whereBetween('created_at', [$startDate, $endDate])
            ->get();
        }
        else
        {
            return Bill::where('type', $type)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        }

    }
}
