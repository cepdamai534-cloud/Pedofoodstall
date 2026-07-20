<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalRevenue' => Payment::where('status', 'Lunas')->sum('amount'),
            'recentOrders' => Order::with('payment')->latest()->limit(5)->get(),
            'lowStockProducts' => Product::orderBy('stock')->limit(5)->get(),
        ]);
    }
}
