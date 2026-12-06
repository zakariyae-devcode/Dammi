<?php

namespace App\Enums;

enum Urgency:String
{
    case NORMAL = 'normal';
    case URGENT = 'urgent';
    case CRITICAL = 'critical';
}
