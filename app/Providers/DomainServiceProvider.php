<?php

namespace App\Providers;

use App\Core\Services\ApiResponseService;
use App\Domains\Auth\Services\AuthService;
use App\Domains\TagManagement\Actions\CreateTagAction;
use App\Domains\TagManagement\Actions\DeleteTagAction;
use App\Domains\TagManagement\Actions\UpdateTagAction;
use App\Domains\TagManagement\Services\TagFilterBuilder;
use App\Domains\TagManagement\Services\TagService;
use App\Domains\TaskManagement\Actions\CreateTaskAction;
use App\Domains\TaskManagement\Actions\DeleteTaskAction;
use App\Domains\TaskManagement\Actions\GetTaskLogsAction;
use App\Domains\TaskManagement\Actions\RestoreTaskAction;
use App\Domains\TaskManagement\Actions\ShowTaskAction;
use App\Domains\TaskManagement\Actions\ToggleTaskStatusAction;
use App\Domains\TaskManagement\Actions\UpdateTaskAction;
use App\Domains\TaskManagement\Services\TaskFilterBuilder;
use App\Domains\TaskManagement\Services\TaskService;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register core services
        $this->app->singleton(ApiResponseService::class);

        // Register domain services
        $this->app->singleton(AuthService::class);
        $this->app->singleton(CreateTagAction::class);
        $this->app->singleton(DeleteTagAction::class);
        $this->app->singleton(UpdateTagAction::class);
        $this->app->singleton(TagFilterBuilder::class);
        $this->app->singleton(TagService::class);
        $this->app->singleton(TaskFilterBuilder::class);
        $this->app->singleton(TaskService::class);
        $this->app->singleton(CreateTaskAction::class);
        $this->app->singleton(DeleteTaskAction::class);
        $this->app->singleton(GetTaskLogsAction::class);
        $this->app->singleton(RestoreTaskAction::class);
        $this->app->singleton(ShowTaskAction::class);
        $this->app->singleton(ToggleTaskStatusAction::class);
        $this->app->singleton(UpdateTaskAction::class);
    }

    public function boot(): void
    {
        //
    }
}
