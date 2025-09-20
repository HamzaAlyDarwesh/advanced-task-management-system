<?php

namespace App\Core\Enums;

enum ResponseType: string
{
    case SUCCESS = 'success';
    case ERROR = 'error';
    case VALIDATION_ERROR = 'validation_error';
    case UNAUTHORIZED = 'unauthorized';
    case FORBIDDEN = 'forbidden';
    case NOT_FOUND = 'not_found';
    case SERVER_ERROR = 'server_error';
    case CONFLICT = 'conflict';
    case BAD_REQUEST = 'bad_request';
}
