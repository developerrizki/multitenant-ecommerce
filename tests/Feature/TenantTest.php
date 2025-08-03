<?php
// tests/Feature/TenantTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Tenant;
use App\Models\Domain;
use Illuminate\Support\Str;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_tenant()
    {
        $tenantData = [
            'id' => Str::uuid(),
            'name' => 'Test Store',
            'email' => 'test@example.com',
        ];

        $tenant = Tenant::create($tenantData);

        $this->assertDatabaseHas('tenants', [
            'name' => 'Test Store',
            'email' => 'test@example.com',
        ]);

        // Test domain creation
        $domain = $tenant->domains()->create([
            'domain' => 'teststore.example.com',
        ]);

        $this->assertDatabaseHas('domains', [
            'domain' => 'teststore.example.com',
            'tenant_id' => $tenant->id,
        ]);
    }

    public function test_tenant_database_isolation()
    {
        // Create two tenants
        $tenant1 = Tenant::create([
            'id' => Str::uuid(),
            'name' => 'Store 1',
            'email' => 'store1@example.com',
        ]);

        $tenant2 = Tenant::create([
            'id' => Str::uuid(),
            'name' => 'Store 2',
            'email' => 'store2@example.com',
        ]);

        // Create domains
        $tenant1->domains()->create(['domain' => 'store1.example.com']);
        $tenant2->domains()->create(['domain' => 'store2.example.com']);

        // Run migrations for both tenants
        $this->artisan('tenants:migrate', ['--tenants' => [$tenant1->id]]);
        $this->artisan('tenants:migrate', ['--tenants' => [$tenant2->id]]);

        // Test that both tenants exist and have proper domains
        $this->assertEquals(2, Tenant::count());
        $this->assertEquals('Store 1', $tenant1->name);
        $this->assertEquals('Store 2', $tenant2->name);
        
        // Test that domains are properly associated
        $this->assertEquals('store1.example.com', $tenant1->domains->first()->domain);
        $this->assertEquals('store2.example.com', $tenant2->domains->first()->domain);
        
        // Test basic tenancy initialization
        tenancy()->initialize($tenant1);
        $this->assertTrue(tenancy()->initialized);
        $this->assertEquals($tenant1->id, tenant()->id);
        
        // Switch to tenant2
        tenancy()->initialize($tenant2);
        $this->assertEquals($tenant2->id, tenant()->id);
    }
}
