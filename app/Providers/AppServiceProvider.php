<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\CategoryRepositoryInterface;
use App\Interfaces\SupplierRepositoryInterface;
use App\Interfaces\Repository\UserRepositoryInterface;
use App\Repositories\CategoryRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\UserRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class
           
           

        );

        $this->app->bind(
             SupplierRepositoryInterface::class,
            SupplierRepository::class
        );

        $this->app->bind(
             UserRepositoryInterface::class,
            UserRepository::class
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
