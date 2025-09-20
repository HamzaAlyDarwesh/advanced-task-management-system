<?php

namespace App\Core\Abstracts;

use App\Core\Contracts\ServiceInterface;
use Illuminate\Support\Facades\Log;

/**
 * Base Service
 */
abstract class BaseService implements ServiceInterface
{
    /**
     * Get the service name.
     */
    public function getServiceName(): string
    {
        return class_basename(static::class);
    }

    /**
     * Handle service exceptions.
     */
    protected function handleException(\Exception $e, string $operation = 'operation'): void
    {
        Log::error("Service [{$this->getServiceName()}] exception during {$operation}: ".$e->getMessage(), [
            'service' => $this->getServiceName(),
            'operation' => $operation,
            'exception' => $e,
            'trace' => $e->getTraceAsString(),
        ]);
    }
}
