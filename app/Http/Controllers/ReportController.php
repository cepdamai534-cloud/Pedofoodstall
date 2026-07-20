<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        $totalRevenue = Payment::where('status', 'Lunas')
            ->sum('amount');
        $averageOrder = Order::avg('total_price') ?? 0;
        $recentPayments = Payment::with(['order.details.product'])
            ->latest()
            ->limit(10)
            ->get();
        $topCategories = OrderDetail::query()
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name', DB::raw('SUM(order_details.subtotal) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        return view('reports.index', compact(
            'totalOrders',
            'totalProducts',
            'totalCategories',
            'totalRevenue',
            'averageOrder',
            'recentPayments',
            'topCategories'
        ));
    }
}
