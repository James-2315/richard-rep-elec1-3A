<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->get();

        $categories = DB::table('categories')->get();

        $orders = DB::table('orders')
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->select('orders.*', 'customers.name as customer_name', 'products.name as product_name')
            ->orderByDesc('orders.created_at')
            ->get();

        $reviews = DB::table('reviews')
            ->join('customers', 'reviews.customer_id', '=', 'customers.id')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->select('reviews.*', 'customers.name as customer_name', 'products.name as product_name')
            ->orderByDesc('reviews.created_at')
            ->get();

        $totalCustomers = DB::table('customers')->count();
        $totalOrders    = DB::table('orders')->count();

        $dailyIncome = DB::table('orders')
            ->whereDate('updated_at', today())
            ->where('status', 'completed')
            ->sum('total_price');

        $ordersPerItem = DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->select('products.name as product_name', DB::raw('COUNT(orders.id) as orders_count'))
            ->groupBy('products.name')
            ->get();

        $monthlyIncome = DB::table('orders')
            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, SUM(total_price) as total")
            ->whereBetween('created_at', [now()->subMonths(6), now()])
            ->groupByRaw("DATE_FORMAT(created_at, '%b %Y')")
            ->orderByRaw("MIN(created_at)")
            ->pluck('total', 'month');

        $orderStatusCounts = DB::table('orders')
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.dashboard', compact(
            'products',
            'categories',
            'orders',
            'reviews',
            'totalCustomers',
            'totalOrders',
            'dailyIncome',
            'ordersPerItem',
            'monthlyIncome',
            'orderStatusCounts'
        ));
    }
}
