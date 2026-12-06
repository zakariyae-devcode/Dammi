<?php

namespace App\Enums;

enum DonationStatus:String
{
    case Pledged = 'pledged';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
