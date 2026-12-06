<?php

namespace App\Enums;

enum RequestStatus:String
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case FULFILLED = 'fulfilled';
    case EXPIRING = 'expiring';
}
