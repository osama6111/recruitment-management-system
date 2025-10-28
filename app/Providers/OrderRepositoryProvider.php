<?php

namespace App\Providers;

use App\Repository\Order\OrderRepository;
use App\Repository\Order\OrderRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class OrderRepositoryProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this ->app->bind(

                OrderRepositoryInterface::class,
                OrderRepository::class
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
