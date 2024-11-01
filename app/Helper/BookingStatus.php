<?php

namespace App\Helper;

enum BookingStatus: string
{
    case ALL = 'all';
    case NEW = 'new';
    case ONSITE = 'onsite';
    case CONFIRM = 'confirm';
    case COMPLETED = 'job-completed';
    case LOST = 'lost';
    case BOGUS = 'bogus';
    case SAVED = 'saved';
    case QUOTED = 'quoted';
}
