<?php

namespace App\Models;

use App\Helper\DateFormat;
use App\Helpers\DateFormatHelper;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tab2 extends TabBaseModel
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'company_id',
        'moving_date',
        'multiple_moving_dates',
        'visit_date',
        'time',
        'flexible_date',
        'one_day_advance',
        'shift_in_2_days',
    ];
    public function getMovingDateAttribute()
    {
        return DateFormatHelper::format($this->attributes['moving_date']);
    }
    protected function getBookingStage(): int
    {
        return 2;
    }



    public function getVisitDateAttribute()
    {
        return DateFormatHelper::format($this->attributes['visit_date']);
    }

    public function getFlexibleDateAttribute()
    {
        return DateFormatHelper::format($this->attributes['flexible_date']);
    }
}
