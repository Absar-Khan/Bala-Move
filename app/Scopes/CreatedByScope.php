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
            $nextnumber = $defaultvalue->bill_value + 1;
            $defaultvalue->bill_value = $nextnumber;
            $defaultvalue->save();
            $model->number = $nextnumber;
        } else {

            $lastNumber = DefaultValue::max('bill_value');
            $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

            DefaultValue::create([
                'user_id' => auth()->user()->id,
                'bill_value' => $nextNumber,
            ]);

            $model->number = $nextNumber;
        }
    }


    public static function lrnumberCreatedBy(Model $model)
    {
        $defaultvalue = DefaultValue::where('user_id', auth()->user()->id)->first();
        if ($defaultvalue) {
            $nextnumber = $defaultvalue->bilty_value + 1;
            $defaultvalue->bilty_value = $nextnumber;
            $defaultvalue->save();
            $model->lr_number ='LR-'. $nextnumber;
        }
        else {

            $lastNumber = DefaultValue::max('bilty_value');
            $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

            DefaultValue::create([
                'user_id' => auth()->user()->id,
                'bilty_value' => $nextNumber,
            ]);

            $model->lr_number ='LR-'. $nextNumber;
        }
    }

    public static function receiptnumberCreatedBy(Model $model)
    {
        $defaultvalue = DefaultValue::where('user_id', auth()->user()->id)->first();
        if ($defaultvalue) {
            $nextnumber = $defaultvalue->money_receipt_value + 1;
            $defaultvalue->money_receipt_value = $nextnumber;
            $defaultvalue->save();
            $model->receipt_number ='REC-'. $nextnumber;
        } else {

            $lastNumber = DefaultValue::max('money_receipt_value');
            $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

            DefaultValue::create([
                'user_id' => auth()->user()->id,
                'money_receipt_value' => $nextNumber,
            ]);

            $model->receipt_number = 'REC-'.$nextNumber;
        }
    }

    public static function setSlug(Model $model)
    {
        $model->slug = GenerateSlug::generate($model->name);
    }
}
