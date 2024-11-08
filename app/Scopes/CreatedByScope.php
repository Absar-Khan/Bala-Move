<?php

namespace App\Scopes;

use App\Helper\GenerateSlug;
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

    public static function receiptnumberCreatedBy(Model $model)
    {
        $model->receipt_number = 'REC-' . date('Ymd') . str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
    }
    public static function lrnumberCreatedBy(Model $model)
    {
        $model->lr_number = 'LR-' . time();
    }

    public static function setSlug(Model $model)
    {
        $model->slug = GenerateSlug::generate($model->name);
    }
}
