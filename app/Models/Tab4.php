<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tab4 extends TabBaseModel
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'full_address_from',
        'size',
        'floor_from',
        'lift_from',
        'distance_from',
        'status',
    ];
    protected $casts = [
        'service_type' => 'array',
        'full_address_from' => 'array',
        'size' => 'array',
        'floor_from' => 'array',
         'lift_from' => 'array',
         'distance_from' => 'array',



    ];


    // public function setSizeAttribute($value)
    // {
    //     $this->attributes['size'] = is_array($value) ? json_encode($value) : $value;
    // }

    public function getSizeAttribute($value)
    {
        return json_decode($value, true);
    }


    public function getFullAddressFromAttribute($value)
    {
        return json_decode($value, true);
    }


    public function getFloorFromAttribute($value)
    {
        return json_decode($value, true);
    }


    public function getLiftFromAttribute($value)
    {
        return json_decode($value, true);
    }



    public function getDistanceFromAttribute($value)
    {
        return json_decode($value, true);
    }



    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    protected function getBookingStage(): int
    {
        return 4;
    }
}
