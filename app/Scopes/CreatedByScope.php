<?php

namespace App\Scopes;

use App\Helper\CheckPackageExpiry;
use App\Helper\GenerateSlug;
use Illuminate\Database\Eloquent\Model;

class CreatedByScope
{
    private static function createdBy($model, $cv = null)
    {
        $model->job_no = 'JOB-' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public static function setCreatedBy(Model $model)
    {
        self::createdBy($model);
    }

    public static function bookingCreatedBy(Model $model)
    {
        self::createdBy($model, 'cv');
    }

    public static function setSlug(Model $model)
    {
        $model->slug = GenerateSlug::generate($model->name);
    }

    // public static function checkPackageTrailEnds(Model $model)
    // {
    //     $model->trial_ends = CheckPackageExpiry::trialExpireDate($model);
    //     $model->save();
    // }
}
