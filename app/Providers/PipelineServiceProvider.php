<?php

namespace App\Providers;

use App\Core\Pipeline\FilterPipeline;
use App\Core\Pipeline\QueryPipeline;
use App\Domains\TaskManagement\Pipeline\TaskFilterPipeline;
use App\Domains\TaskManagement\Pipeline\TaskQueryPipeline;
use Illuminate\Support\ServiceProvider;

class PipelineServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register pipeline services
        $this->app->singleton(FilterPipeline::class);
        $this->app->singleton(QueryPipeline::class);
        $this->app->singleton(TaskFilterPipeline::class);
        $this->app->singleton(TaskQueryPipeline::class);
    }

    public function boot(): void
    {
        //
    }
}
