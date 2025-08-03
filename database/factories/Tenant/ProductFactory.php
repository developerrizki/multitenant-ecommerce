<?php

namespace Database\Factories\Tenant;

use App\Models\Tenant\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $products = [
            'Gaming Laptop', 'Wireless Headphones', 'Smart Watch', 'Bluetooth Speaker',
            'Digital Camera', 'Tablet', 'Smartphone', 'Fitness Tracker',
            'Wireless Mouse', 'Keyboard', 'Monitor', 'External Hard Drive',
            'Power Bank', 'USB Cable', 'Phone Case', 'Screen Protector'
        ];

        // Default placeholder images from various sources
        $defaultImages = [
            'https://via.placeholder.com/400x400/3B82F6/FFFFFF?text=Product+Image',
            'https://via.placeholder.com/400x400/EF4444/FFFFFF?text=Product+Photo',
            'https://via.placeholder.com/400x400/10B981/FFFFFF?text=Item+Image',
            'https://via.placeholder.com/400x400/F59E0B/FFFFFF?text=Product+Pic',
            'https://via.placeholder.com/400x400/8B5CF6/FFFFFF?text=Sample+Image',
            'https://via.placeholder.com/400x400/EC4899/FFFFFF?text=Demo+Product',
            'https://picsum.photos/400/400?random=1',
            'https://picsum.photos/400/400?random=2',
            'https://picsum.photos/400/400?random=3',
            'https://picsum.photos/400/400?random=4',
            'https://picsum.photos/400/400?random=5',
            'https://picsum.photos/400/400?random=6',
        ];

        // Generate 1-3 random images for each product
        $imageCount = $this->faker->numberBetween(1, 3);
        $productImages = $this->faker->randomElements($defaultImages, $imageCount);

        return [
            'name' => $this->faker->randomElement($products) . ' ' . $this->faker->randomElement(['Pro', 'Plus', 'Max', 'Lite', 'Standard', 'Premium']),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'sku' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{3}'),
            'category_id' => \App\Models\Tenant\Category::factory(),
            'is_active' => true,
            'images' => $productImages,
        ];
    }
}
