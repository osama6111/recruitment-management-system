<?php

namespace App\Providers;

use App\Repository\Client\ClientRepository;
use App\Repository\Client\ClientRepositoryInterface;
use App\Repository\Interview\InterviewDetailsRepository;
use App\Repository\Interview\InterviewDetailsRepositoryInterface;
use App\Repository\Interview\InterviewRepositoryInterface as InterviewInterviewRepositoryInterface;
use App\Repository\Interview\InterviewRepository;
use App\Repository\Worker\WorkerDetailsRepository;
use App\Repository\Worker\WorkerDetailsRepositoryInterface;
use App\Repository\Worker\WorkerRepository;
use App\Repository\Worker\WorkerRepositoryInterface;
use App\Services\Client\ClientService;
use App\Services\Interview\InterviewService;
use App\Services\Worker\WorkerService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    // WorkerDetailsRepository


    public function register()
    {
        
        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);
        $this->app->bind(WorkerRepositoryInterface::class, WorkerRepository::class);
        $this->app->bind(WorkerDetailsRepositoryInterface::class, WorkerDetailsRepository::class);
    
        // ربط الواجهة InterviewRepositoryInterface بالكلاس InterviewRepository
        $this->app->bind(InterviewInterviewRepositoryInterface::class, InterviewRepository::class);
        // ربط الواجهة InterviewDetailsRepositoryInterface بالكلاس InterviewDetailsRepository
        $this->app->bind(InterviewDetailsRepositoryInterface::class, InterviewDetailsRepository::class);
    

        // تعريف الخدمات كـ singleton
        $this->app->singleton(WorkerService::class, function ($app) {
            return new WorkerService(
                $app->make(WorkerRepositoryInterface::class), 
                $app->make(WorkerDetailsRepositoryInterface::class)            
            );
        });
    
        $this->app->singleton(InterviewService::class, function ($app) {
            return new InterviewService(
                $app->make(InterviewInterviewRepositoryInterface::class), 
                $app->make(InterviewDetailsRepositoryInterface::class)            
            );
        });
    
        $this->app->singleton(ClientService::class, function ($app) {
            return new ClientService($app->make(ClientRepository::class));
        });
    }
    

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        DB::statement("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;");
        DB::statement("SET NAMES 'utf8mb4'");
        DB::statement("SET CHARACTER SET 'utf8mb4'");
        Paginator::useBootstrapFive();
    }
}
