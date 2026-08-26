<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Listing;
use App\Models\User;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Carbon::setLocale(app()->getLocale());

        View::composer('layouts.guest', function ($view) {

            $completedCount = Listing::where('status', 'completed')->sum('quantity');


            $activeDrivers = User::where('role', 'driver')->where('status', 'active')->count();

            $partnerCharities = User::where('role', 'receiver')->where('status', 'active')->count();

            $view->with(compact('completedCount', 'activeDrivers', 'partnerCharities'));
        });
    }
}
