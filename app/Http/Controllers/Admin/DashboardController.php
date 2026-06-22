<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalCategories = Category::count();

        $totalProducts = Product::count();

        $totalOrders = Order::count();

        $totalRevenue = Order::where('status', 'completed')
            ->sum('total_amount');

        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCategories',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'latestOrders'
        ));
    }
}