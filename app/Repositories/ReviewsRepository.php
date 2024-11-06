<?php

namespace App\Repositories;

use App\Constants\Constants;
use App\Dto\ReviewsDto;
use App\Helper\BaseQuery;
use App\Helper\BookingStatus;
use App\Helper\FileUpload;
use App\Models\Reviews;
use Illuminate\Support\Facades\Auth;

class ReviewsRepository
{
    use BaseQuery, FileUpload;

    private $_imgPath = 'files/';
    private $_model = null;

    /**
     * Create a new service instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Reviews $model)
    {
        $this->_model = $model;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->get_all($this->_model);

        // $user = Auth::user();

        // if ($user && $user->hasRole(Constants::COMPANY)) {
        //     $bookings = $user->company->booking()
        //         ->where('status', BookingStatus::COMPLETED->value)
        //         ->with('review')
        //         ->get();
        //     return $bookings;
        // } elseif ($user && $user->hasRole(Constants::SUPERADMIN)) {
        //     return $this->get_all($this->_model);
        // }

        // return null;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewsDto $data)
    {
        $dataArray = $data->toArray();
        return $this->add($this->_model, $dataArray);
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
    public function update($id, ReviewsDto $data)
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
