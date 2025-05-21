<?php



namespace App\Providers;
use Illuminate\Pagination\Paginator;


use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Set the default string length for database migrations
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        // Register the app-layout component


        // Add any other bootstrapping code here
    }





    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }
}
