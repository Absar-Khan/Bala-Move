<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tab7 extends TabBaseModel
{
    use HasFactory, HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'services',
        'amounts',
        'quantities',
        'notes',
        'status'
    ];

    protected function getBookingStage(): int
    {
        return 7;
    }
    protected $casts = [
        'services' => 'json',
        'amounts' => 'json',
        'quantities' => 'json',
        'notes' => 'json',
    ];
}
