<?php

namespace App\Helper;

use Carbon\Carbon;

class DateFormat
{
    public static function format($date)
    {
        if ($date == null) {
            return Carbon::parse("00-00-0000")->format('d/m/Y');
        }

        return Carbon::parse($date)->format('d/m/Y');
    }
}
