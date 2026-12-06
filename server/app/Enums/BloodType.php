<?php

namespace App\Enums\Enums;

enum BloodType:String
{
    case APOSITIVE = 'A+';
    case ANEGATIVE = 'A-';
    case BPOSITIVE = 'B+';
    case BNEGATIVE = 'B-';
    case ABPOSITIVE = 'AB+';
    case ABNEGATIVE = 'AB-';
    case OPOSITIVE = 'O+';
    case ONEGATIVE = 'O-';
}
