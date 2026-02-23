<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all'); // daily, weekly, monthly, all
        $query = Sale::with('cashier', 'items.product');

        // Apply date filter
        switch ($filter) {
            case 'daily':
                $query->whereDate('created_at', today());
                break;
            case 'weekly':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'monthly':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
        }

        // Additional filters (date range, cashier, payment method)
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by cashier
        if ($request->filled('cashier_id')) {
            $query->where('cashier_id', $request->cashier_id);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $sales = $query->latest()->paginate(20)->appends($request->query());
        
        // Calculate totals based on filter
        $totalsQuery = Sale::query();
        switch ($filter) {
            case 'daily':
                $totalsQuery->whereDate('created_at', today());
                break;
            case 'weekly':
                $totalsQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'monthly':
                $totalsQuery->whereMonth('created_at', now()->month)
                           ->whereYear('created_at', now()->year);
                break;
        }
        
        $totalSales = $totalsQuery->sum('total');
        $totalTransactions = $totalsQuery->count();
        
        // Chart data based on filter
        if ($filter === 'weekly') {
            // Daily for the week
            $chartQuery = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total')
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->groupBy('date')
                ->orderBy('date')
                ->get();
            
            $monthLabels = [];
            $monthAmounts = [];
            for ($i = 0; $i < 7; $i++) {
                $date = now()->startOfWeek()->addDays($i);
                $monthLabels[] = $date->format('D');
                $sale = $chartQuery->firstWhere('date', $date->format('Y-m-d'));
                $monthAmounts[] = $sale ? $sale->total : 0;
            }
        } elseif ($filter === 'monthly') {
            // Weekly breakdown for the month
            $chartQuery = Sale::selectRaw('WEEK(created_at, 1) as week, SUM(total) as total')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->groupBy('week')
                ->orderBy('week')
                ->get();
            
            $weeksInMonth = ceil(now()->daysInMonth / 7);
            $monthLabels = [];
            $monthAmounts = [];
            $currentWeek = now()->startOfMonth()->weekOfYear;
            
            for ($i = 0; $i < $weeksInMonth; $i++) {
                $monthLabels[] = 'Week ' . ($i + 1);
                $sale = $chartQuery->firstWhere('week', $currentWeek + $i);
                $monthAmounts[] = $sale ? $sale->total : 0;
            }
        } elseif ($filter === 'daily') {
            // Hourly breakdown for today
            $chartQuery = Sale::selectRaw('HOUR(created_at) as hour, SUM(total) as total')
                ->whereDate('created_at', today())
                ->groupBy('hour')
                ->orderBy('hour')
                ->get();
            
            $monthLabels = [];
            $monthAmounts = [];
            for ($i = 0; $i < 24; $i++) {
                $monthLabels[] = sprintf('%02d:00', $i);
                $sale = $chartQuery->firstWhere('hour', $i);
                $monthAmounts[] = $sale ? $sale->total : 0;
            }
        } else {
            // Monthly sales for last 6 months (default)
            $monthlySales = Sale::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total) as total')
                ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
                ->groupBy('month')
                ->orderBy('month')
                ->get();
            
            // Fill missing months
            $monthLabels = [];
            $monthAmounts = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->subMonths($i)->format('Y-m');
                $monthLabels[] = now()->subMonths($i)->format('M Y');
                $sale = $monthlySales->firstWhere('month', $month);
                $monthAmounts[] = $sale ? $sale->total : 0;
            }
        }
        
        // Payment methods distribution
        $paymentMethodsQuery = Sale::selectRaw('payment_method, COUNT(*) as count, SUM(total) as total');
        switch ($filter) {
            case 'daily':
                $paymentMethodsQuery->whereDate('created_at', today());
                break;
            case 'weekly':
                $paymentMethodsQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'monthly':
                $paymentMethodsQuery->whereMonth('created_at', now()->month)
                                   ->whereYear('created_at', now()->year);
                break;
        }
        $paymentMethods = $paymentMethodsQuery->groupBy('payment_method')->get();
        
        $settings = Setting::first();
        return view('admin.reports.sales', compact(
            'sales', 
            'totalSales', 
            'totalTransactions',
            'monthLabels',
            'monthAmounts',
            'paymentMethods',
            'settings',
            'filter'
        ));
    }

    public function todaySales()
    {
        $sales = Sale::with('cashier', 'items.product')
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        $totalSales = $sales->sum('total');
        $totalTransactions = $sales->count();

        return view('admin.reports.today', compact('sales', 'totalSales', 'totalTransactions'));
    }

    public function show(Sale $sale)
    {
        $sale->load('cashier', 'items.product');
        $settings = Setting::first();
        return view('admin.reports.show', compact('sale', 'settings'));
    }
}
