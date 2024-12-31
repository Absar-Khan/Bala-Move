<?php

namespace App\Repositories;

use App\Constants\Constants;
use App\Dto\MoneyReceiptDto;
use App\Dto\SignatureDto;
use App\Helper\BaseQuery;
use App\Helper\FileUpload;
use App\Models\MoneyReceipt;
use Carbon\Carbon;

class MoneyReceiptRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'MoneyReceiptSignature/Signature';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(MoneyReceipt $model)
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
    public function store(MoneyReceiptDto $data)
    {
        $dataArray = $data->toArray();


        $dataResult = $this->add($this->_model, $dataArray);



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
    public function update($id, MoneyReceiptDto $data)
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
    public function uploadSignature($id, SignatureDto $data)
    {
        //  dd($data);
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

    public function uploadSignatureBill($id, SignatureDto $data)
    {
        $dataResult = $this->checkRecord($id);

        if (!$dataResult) {
            throw new \Exception("Record not found for ID: {$id}");
        }

        // Generate a unique file name for the signature
        $fileName = uniqid('signature_') . '.png';
        $filePath = public_path('images/signatures/' . $fileName);

        // Ensure the directory exists
        $directory = dirname($filePath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($filePath, $data->signatureData);

        $dataResult->update([
            'sig_name'   => $data->name,
            'sig_email'  => $data->email,
            'sig_contact' => $data->phone,
            'signature'  => 'images/signatures/' . $fileName,
        ]);

        return response()->json(['message' => 'Signature updated successfully.']);
    }
}
