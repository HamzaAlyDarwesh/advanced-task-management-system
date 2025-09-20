<?php

namespace App\Core\Contracts;

/**
 * PipelineInterface
 */
interface PipelineInterface
{
    /**
     * Process the pipeline with the given data.
     */
    public function process($data, callable $next);
}
