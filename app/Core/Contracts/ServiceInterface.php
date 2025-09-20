<?php

namespace App\Core\Contracts;

/**
 * ServiceInterface
 */
interface ServiceInterface
{
    /**
     * Get the service name.
     */
    public function getServiceName(): string;
}
