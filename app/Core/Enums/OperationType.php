<?php

namespace App\Core\Enums;

enum OperationType: string
{
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
    case RESTORE = 'restore';
}
