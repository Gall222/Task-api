<?php

namespace App\Providers;

use App\Modules\Sender\Services\MailService;
use App\Modules\Sender\Services\MailServiceInterface;
use App\Modules\Task\Repositories\TaskRepository;
use App\Modules\Task\Repositories\TaskRepositoryInterface;
use App\Modules\Task\Services\TaskService;
use App\Modules\Task\Services\TaskServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            TaskRepositoryInterface::class,
            TaskRepository::class,
        );
        $this->app->bind(
            TaskServiceInterface::class,
            TaskService::class,
        );
        $this->app->bind(
            MailServiceInterface::class,
            MailService::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
