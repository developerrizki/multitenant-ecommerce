<?php
// app/Console/Commands/SeedTenantCommand.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan;

class SeedTenantCommand extends Command
{
    protected $signature = 'tenant:seed {tenant_id}';
    protected $description = 'Seed a specific tenant database';

    public function handle()
    {
        $tenantId = $this->argument('tenant_id');
        
        $tenant = Tenant::find($tenantId);
        
        if (!$tenant) {
            $this->error('Tenant not found');
            return 1;
        }

        $tenant->run(function () {
            $this->info('Seeding tenant database...');
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\TenantSeeder',
                '--force' => true,
            ]);
            $this->info('Tenant database seeded successfully!');
        });

        return 0;
    }
}