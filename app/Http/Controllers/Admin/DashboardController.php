<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalProducts = Product::count();
        $totalSales = Sale::sum('total');
        $todaySales = Sale::whereDate('created_at', today())->sum('total');
        $totalCashiers = User::where('role', 'cashier')->count();
        $lowStockProducts = Product::where('quantity', '<=', DB::raw('alert_quantity'))->count();
        
        // Recent sales
        $recentSales = Sale::with('cashier', 'items.product')
            ->latest()
            ->take(10)
            ->get();
        
        // Top selling products
        $topProducts = Product::withCount(['saleItems as total_sold' => function($query) {
            $query->select(DB::raw('SUM(quantity)'));
        }])
        ->orderBy('total_sold', 'desc')
        ->take(5)
        ->get();
        
        // Sales trend data (last 7 days)
        $salesTrend = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        // Fill missing dates with zero
        $trendDates = [];
        $trendAmounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $trendDates[] = now()->subDays($i)->format('M d');
            $sale = $salesTrend->firstWhere('date', $date);
            $trendAmounts[] = $sale ? $sale->total : 0;
        }
        
        // Category-wise sales
        $categorySales = Category::select('categories.id', 'categories.name', 'categories.icon')
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id')
            ->selectRaw('COALESCE(SUM(sale_items.subtotal), 0) as total_sales')
            ->groupBy('categories.id', 'categories.name', 'categories.icon')
            ->having('total_sales', '>', 0)
            ->orderBy('total_sales', 'desc')
            ->take(5)
            ->get();
        
        // Get settings
        $settings = Setting::first();
        
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalSales',
            'todaySales',
            'totalCashiers',
            'lowStockProducts',
            'recentSales',
            'topProducts',
            'trendDates',
            'trendAmounts',
            'categorySales',
            'settings'
        ));
    }
}
