<?php

namespace App\Providers;
use App\Models\Informasi;
use App\Models\Skill;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $view->with('informasi', Informasi::first());
            $view->with('skills', Skill::first());
        });
           
       
    }
}