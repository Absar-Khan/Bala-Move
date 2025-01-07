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

class Bill extends Model
{
    use HasFactory,
        HasUuids,
        FileUpload,
        FileRelationship,
        SoftDeletes;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (request()->type !== 'bill') {
                CreatedByScope::billnumberCreatedBy($model);
            } else {
                $model->number = request()->number;
            }
        });

    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'type',
        'date',
        'number',
        'name',
        'co',
        'mobile',
        'vehicle_number',
        'gst_number',
        'moving_date',
        'from_name',
        'from_details',
        'to_name',
        'to_details',
        'freight_visibility',
        'freight_value',
        'packing_visibility',
        'packing_value',
        'loading_visibility',
        'loading_value',
        'unloading_visibility',
        'unloading_value',
        'unpacking_visibility',
        'unpacking_value',
        'insurance_visibility',
        'insurance_value',
        'car_visibility',
        'car_value',
        'storage_gst_type',
        'storage_visibility',
        'storage_value',
        'gst_visibility',
        'gst_percentage',
        'remarks',
        'payment_type',
        'total',
        'subtotal',
        'reminder',
        'note',
        'tag',
    ];
    // public function getDateAttribute()
    // {
    //     return DateFormatHelper::format($this->created_at);
    // }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
