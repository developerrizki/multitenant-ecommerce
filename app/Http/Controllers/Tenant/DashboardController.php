<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Product;
use App\Models\Tenant\Order;
use App\Models\Tenant\User;
use App\Models\Tenant\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_customers' => User::role('customer')->count(),
            'total_categories' => Category::count(),
            'revenue' => Order::where('status', 'delivered')->sum('total_amount'),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return response()->json([
            'stats' => $stats,
            'recent_orders' => $recentOrders,
        ]);
    }
}