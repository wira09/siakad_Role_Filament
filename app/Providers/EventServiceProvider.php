<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Events\Auth\Registered;
use App\Listeners\AssignRoleOnRegistration;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $listen = [
        Registered::class => [
            AssignRoleOnRegistration::class,
        ],
    ];
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
