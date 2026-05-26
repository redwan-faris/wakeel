<?php

namespace App\Providers;

use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\FamilyPayment;
use App\Observers\ActivityObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Family::observe(ActivityObserver::class);
        FamilyMember::observe(ActivityObserver::class);
        FamilyPayment::observe(ActivityObserver::class);
    }
}
