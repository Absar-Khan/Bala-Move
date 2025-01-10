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

class Bilty extends Model
{
    use HasFactory, HasUuids, FileUpload, FileRelationship, SoftDeletes;
    protected $table = 'bilties';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'lr_number',
        'lr_date',
        'from_location',
        'to_location',
        'vehicle_number',
        'mobile_number',
        'risk_carrier',
        'consignor_name',
        'consignor_pincode',
        'consignor_address',
        'consignor_mobile',
        'consignor_gst',
        'consignee_name',
        'consignee_pincode',
        'consignee_address',
        'consignee_city',
        'consignee_mobile',
        'consignee_gst',
        'goods_description',
        'number',
        'actual_weight',
        'charged_weight',
        'weight_unit',
        'private_marks',
        'note',
        'insurance_company',
        'policy_number',
        'policy_date',
        'insurance_amount',
        'halting_amount',
        'halting_per_day',
        'freight',
        'to_pay',
        'payable_at',
        'paid',
        'packing',
        'loading',
        'unloading',
        'other_charges',
        'gst_payable',
        'st_charge',
        'gst_charge',
        'total',
        'invoice_number',
        'goods_value',
        'date',
        'reminder',
        'tag',
        'car_condition_number'
    ];
    // public function getLrDateAttribute()
    // {
    //     return DateFormatHelper::format($this->lr_date);
    // }
    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            CreatedByScope::lrnumberCreatedBy($model);
        });
    }
    // protected static function boot()
    // {
    //     parent::boot();
    //     static::creating(function ($model) {
    //         if (!$model->lr_number) {
    //             $model->lr_number = 'LR-' . strtoupper(uniqid());
    //         }

    //         CreatedByScope::lrnumberCreatedBy($model);
    //     });
    //     static::updating(function ($model) {
    //         if (!$model->lr_number) {
    //             $model->lr_number = 'LR-' . strtoupper(uniqid());
    //         }
    //     });
    // }
}
