<?php
namespace Tests;

use App\Models\Tenant;
use App\Models\Domain;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TenantTestCase extends BaseTestCase
{
    protected $tenant;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->createTenant();
    }

    protected function createTenant()
    {
        $this->tenant = Tenant::create([
            'id' => Str::uuid(),
            'name' => 'Test Tenant',
            'email' => 'test@tenant.com',
        ]);

        Domain::create([
            'domain' => 'test.localhost',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    protected function initializeTenancy()
    {
        tenancy()->initialize($this->tenant);
        
        // Run tenant migrations
        $this->artisan('tenants:migrate', ['--tenants' => [$this->tenant->id]]);
        
        // Seed tenant database
        $this->artisan('db:seed', [
            '--class' => 'Database\\Seeders\\TenantSeeder',
            '--force' => true,
        ]);
    }
}