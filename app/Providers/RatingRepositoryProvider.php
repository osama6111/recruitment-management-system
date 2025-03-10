<?php

namespace App\Providers;

use App\Repository\RatingRepository;
use App\Repository\RatingRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RatingRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this ->app->bind(

                RatingRepositoryInterface::class,
                RatingRepository::class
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
