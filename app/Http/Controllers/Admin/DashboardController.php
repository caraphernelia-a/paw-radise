<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalCats = Cat::count();
        $totalProducts = Product::count();

        $recentOrders = Order::with('items')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalOrders', 'totalCats', 'totalProducts', 'recentOrders'));
    }
}
