<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tab5 extends TabBaseModel
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'full_address_to',
        'size',
        'floor_to',
        'lift_to',
        'distance_to',
        'note',
        'status',
    ];
    protected $casts = [
        'full_address_to' => 'array',
        'size' => 'array',
        'floor_to' => 'array',
         'lift_to' => 'array',
         'distance_to' => 'array',
    ];
    protected function getBookingStage(): int
    {
        return 5;
    }
    // public function getSizeAttribute($value)
    // {
    //     return $value ? explode(',', $value) : [];
    // }
      public function getSizeAttribute($value)
    {
        return json_decode($value, true);
    }

}
