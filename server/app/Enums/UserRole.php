<?php

namespace App\Enums;

enum UserRole:String
{
    
    case SuperAdmin ='superadmin';

    case ADMIN = 'admin';

    case USER = 'user';

    
}
