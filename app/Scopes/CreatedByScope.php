<?php

namespace App\Scopes;

use App\Helper\GenerateSlug;
use App\Models\DefaultValue;
use Illuminate\Database\Eloquent\Model;

class CreatedByScope
{
    private static function createdBy($model)
    {
        $model->user_id = auth()->id();
    }

    public static function setCreatedBy(Model $model)
    {
        self::createdBy($model);
    }

    public static function bookingCreatedBy(Model $model)
    {
        $model->job_no = 'JOB-' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public static function billnumberCreatedBy(Model $model)
    {

        $defaultvalue = DefaultValue::where('user_id', auth()->user()->id)->first();
        if ($defaultvalue) {
            $nextnumber = $defaultvalue->start_value + 1;
            $defaultvalue->start_value = $nextnumber;
            $defaultvalue->save();
            $model->number = $nextnumber;
        } else {

            $lastNumber = DefaultValue::max('start_value');
            $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

            DefaultValue::create([
                'user_id' => auth()->user()->id,
                'start_value' => $nextNumber,
            ]);

            $model->number = $nextNumber;
        }
    }


    public static function lrnumberCreatedBy(Model $model)
    {
        $model->lr_number = 'LR-' . time();
    }

    public static function receiptnumberCreatedBy(Model $model)
    {
        $model->receipt_number = 'REC-' . time();
    }

    public static function setSlug(Model $model)
    {
        $model->slug = GenerateSlug::generate($model->name);
    }
}
