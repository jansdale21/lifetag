<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        // Register audit log observers for important models
        \App\Models\Patient::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Appointment::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Vaccination::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\Prescription::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\InventoryItem::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\User::observe(\App\Observers\AuditLogObserver::class);
        \App\Models\NfcTag::observe(\App\Observers\AuditLogObserver::class);
    }
}
