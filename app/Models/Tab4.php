<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tab4 extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'booking_id',
        'full_address_from',
        'size',
        'floor_from',
        'lift_from',
        'distance_from',
        'status',
    ];
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
