<?php

namespace App\Models;

use App\Helpers\DateFormatHelper;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarCondition extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'name',
        'from',
        'to',
        'mobile_number',
        'email_id',
        'date',
        'vehicle_type',
        'brand_name',
        'vehicle_number',
        'color',
        'kilometres',
        'dent_or_other_details',
        'owner_note',
        'accessories',
    ];
    public function getDateAttribute()
    {
        return DateFormatHelper::format($this->created_at);
    }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
