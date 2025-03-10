<?php

namespace App\Providers;

use App\Repository\InterviewRepository;
use App\Repository\InterviewRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class InterviewRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this ->app->bind(

                InterviewRepositoryInterface::class,
                InterviewRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
