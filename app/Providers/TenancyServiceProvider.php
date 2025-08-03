<?php
// app/Providers/TenancyServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events;
use Stancl\Tenancy\Jobs;
use Stancl\Tenancy\Listeners;
use Stancl\Tenancy\Middleware;

class TenancyServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        $this->bootEvents();
    }

    protected function bootEvents()
    {
        // Events\TenantCreated::class => [
        //     Jobs\CreateDatabase::class,
        //     Jobs\MigrateDatabase::class,
        //     Jobs\SeedDatabase::class,
        // ];

        // Events\TenantDeleted::class => [
        //     Jobs\DeleteDatabase::class,
        // ];
    }
}