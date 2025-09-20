<?php

namespace App\Core\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case USER = 'user';
}
