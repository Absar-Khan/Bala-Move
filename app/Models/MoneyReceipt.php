<?php

namespace App\Models;

use App\Helper\FileUpload;
use App\Helpers\DateFormatHelper;
use App\Relationships\FileRelationship;
use App\Scopes\CreatedByScope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MoneyReceipt extends Model
{
    use HasFactory, HasUuids, FileUpload, FileRelationship,SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            CreatedByScope::receiptnumberCreatedBy($model);
        });
    }
    protected $fillable = [
        'booking_id',
        'name',
        'receipt_number',
        'move_from',
        'move_to',
        'payment_type',
        'payment_amount',
        'blance',
        'total',
        'shifting_date',
        'payment_mode',
        'mobile_no',
        'sig_name',
        'sig_contact',
        'sig_email',
        'signature',
        'reminder',
        'note',
        'tag',
    ];


    // public function getShiftingDateAttribute()
    // {
    //     return DateFormatHelper::format($this->created_at);
    // }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function getTotalAmountAttribute()
    {
        return $this->attributes['total'] . " $";
    }
}
