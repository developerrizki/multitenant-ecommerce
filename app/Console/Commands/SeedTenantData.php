<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;
use Database\Seeders\TenantSeeder;
use Illuminate\Support\Facades\Artisan;

class SeedTenantData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:seed {tenant_id?} {--all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed tenant data for a specific tenant or all tenants';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('all')) {
            $this->seedAllTenants();
        } elseif ($tenantId = $this->argument('tenant_id')) {
            $this->seedTenant($tenantId);
        } else {
            $this->error('Please provide a tenant ID or use --all flag');
            return 1;
        }

        return 0;
    }

    private function seedAllTenants()
    {
        $tenants = Tenant::all();
        
        if ($tenants->isEmpty()) {
            $this->warn('No tenants found. Please create tenants first.');
            return;
        }

        $this->info('Seeding data for all tenants...');
        
        foreach ($tenants as $tenant) {
            $this->seedTenant($tenant->id);
        }
        
        $this->info('Completed seeding all tenants.');
    }

    private function seedTenant($tenantId)
    {
        $tenant = Tenant::find($tenantId);
        
        if (!$tenant) {
            $this->error("Tenant with ID {$tenantId} not found.");
            return;
        }

        $this->info("Seeding data for tenant: {$tenant->name} (ID: {$tenantId})");
        
        // Switch to tenant context and run seeder
        $tenant->run(function () {
            $seeder = new TenantSeeder();
            $seeder->run();
        });
        
        $this->info("✓ Completed seeding for tenant: {$tenant->name}");
    }
}
