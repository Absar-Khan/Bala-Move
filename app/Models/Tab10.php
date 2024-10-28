<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tab10 extends TabBaseModel
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'save_or_quote',
        'particulars',
        'units',
        'amounts',
    ];

    protected $casts = [
        'particulars' => 'array',
        'units' => 'array',
        'amounts' => 'array',
    ];
    protected function getBookingStage(): int
    {
        return 10;
    }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
