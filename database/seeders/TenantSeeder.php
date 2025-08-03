<?php
// database/seeders/TenantSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant\User;
use App\Models\Tenant\Category;
use App\Models\Tenant\Product;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles and permissions with explicit guard (only if they don't exist)
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $permissions = [
            'manage products',
            'manage categories',
            'manage orders',
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole->syncPermissions($permissions);

        // Create admin user (only if doesn't exist)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Create customer user (only if doesn't exist)
        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if (!$customer->hasRole('customer')) {
            $customer->assignRole('customer');
        }

        // Create sample categories (only if they don't exist)
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Clothing', 'description' => 'Fashion and clothing items'],
            ['name' => 'Books', 'description' => 'Books and educational materials'],
            ['name' => 'Home & Garden', 'description' => 'Home improvement and garden supplies'],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['name' => $categoryData['name']],
                $categoryData
            );
        }

        // Create sample products with default images
        $products = [
            [
                'name' => 'Smartphone',
                'description' => 'Latest smartphone with advanced features',
                'price' => 699.99,
                'stock_quantity' => 50,
                'sku' => 'PHONE-001',
                'category_id' => 1,
                'images' => [
                    'https://via.placeholder.com/400x400/3B82F6/FFFFFF?text=Smartphone',
                    'https://picsum.photos/400/400?random=10'
                ],
            ],
            [
                'name' => 'Laptop',
                'description' => 'High-performance laptop for work and gaming',
                'price' => 1299.99,
                'stock_quantity' => 30,
                'sku' => 'LAPTOP-001',
                'category_id' => 1,
                'images' => [
                    'https://via.placeholder.com/400x400/EF4444/FFFFFF?text=Laptop',
                    'https://picsum.photos/400/400?random=11',
                    'https://picsum.photos/400/400?random=12'
                ],
            ],
            [
                'name' => 'T-Shirt',
                'description' => 'Comfortable cotton t-shirt',
                'price' => 19.99,
                'stock_quantity' => 100,
                'sku' => 'SHIRT-001',
                'category_id' => 2,
                'images' => [
                    'https://via.placeholder.com/400x400/10B981/FFFFFF?text=T-Shirt',
                    'https://picsum.photos/400/400?random=13'
                ],
            ],
            [
                'name' => 'Programming Book',
                'description' => 'Learn programming with this comprehensive guide',
                'price' => 39.99,
                'stock_quantity' => 75,
                'sku' => 'BOOK-001',
                'category_id' => 3,
                'images' => [
                    'https://via.placeholder.com/400x400/F59E0B/FFFFFF?text=Programming+Book',
                    'https://picsum.photos/400/400?random=14',
                    'https://picsum.photos/400/400?random=15'
                ],
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}