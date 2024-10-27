<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class TabBaseModel extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            $model->updateBookingStage();
        });
    }

    abstract protected function getBookingStage(): int;

    protected function updateBookingStage()
    {
        $booking = Booking::find($this->booking_id);

        if ($booking) {
            $booking->stage = $this->getBookingStage();
            $booking->save();
        }
    }
}
