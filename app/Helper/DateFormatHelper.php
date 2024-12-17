<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateFormatHelper
{
    /**
     * Format the given date to dd-mm-yyyy.
     *
     * @param  string|\Carbon\Carbon|null  $date
     * @return string
     */
    public static function format($date)
    {
        if (!$date) {
            return '';
        }


        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return $date instanceof Carbon ? $date->format('d-m-Y') : $date;
    }
}
