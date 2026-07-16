<?php

namespace App\Providers;

use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $currentSchoolYear = AnneeScolaire::where('actif', true)->first();
            $allSchoolYears = AnneeScolaire::orderByDesc('date_debut')->get();
            $view->with(compact('currentSchoolYear', 'allSchoolYears'));
        });
    }
}
