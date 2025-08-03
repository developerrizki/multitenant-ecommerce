<?php
// tests/Feature/ProductManagementTest.php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TenantTestCase;
use App\Models\Tenant\User;
use App\Models\Tenant\Product;
use App\Models\Tenant\Category;
use Laravel\Sanctum\Sanctum;

class ProductManagementTest extends TenantTestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product()
    {
        $this->initializeTenancy();

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $category = Category::factory()->create();

        Sanctum::actingAs($admin);

        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 99.99,
            'stock_quantity' => 10,
            'sku' => 'TEST-001',
            'category_id' => $category->id,
        ];

        $response = $this->postJson('/api/admin/products', $productData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => 99.99,
        ]);
    }

    public function test_customer_cannot_create_product()
    {
        $this->initializeTenancy();

        $customer = User::factory()->create();
        $customer->assignRole('customer');
        
        $category = Category::factory()->create();

        Sanctum::actingAs($customer);

        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 99.99,
            'stock_quantity' => 10,
            'sku' => 'TEST-001',
            'category_id' => $category->id,
        ];

        $response = $this->postJson('/api/admin/products', $productData);

        $response->assertStatus(403);
    }

    public function test_can_fetch_products()
    {
        $this->initializeTenancy();

        // Clear any existing products first
        Product::query()->delete();
        
        // Create categories first
        $categories = Category::factory()->count(3)->create();
        
        // Create products with existing categories
        Product::factory()->count(5)->create([
            'category_id' => $categories->random()->id,
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
        $response->assertJsonCount(5, 'data');
    }
}