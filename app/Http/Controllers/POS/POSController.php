<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class POSController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $products = Product::with(['category', 'variations' => function($query) {
                $query->where('is_active', true)->orderBy('is_default', 'desc');
            }])
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->get();
        $settings = Setting::first();
        
        return view('pos.dashboard', compact('categories', 'products', 'settings'));
    }

    public function getProductByCode(Request $request)
    {
        $product = Product::where('item_code', $request->code)
            ->where('is_active', true)
            ->first();
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        
        if ($product->quantity <= 0) {
            return response()->json(['error' => 'Product out of stock'], 400);
        }
        
        return response()->json($product);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->get('query');
        
        $products = Product::where('is_active', true)
            ->where('quantity', '>', 0)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('item_code', 'like', "%{$query}%");
            })
            ->with('category')
            ->get();
        
        return response()->json($products);
    }

    public function getProductsByCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->get();
        
        return response()->json($products);
    }

    public function createSale(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.gst_rate' => 'nullable|numeric',
            'items.*.gst_amount' => 'nullable|numeric',
            'items.*.product_variation_id' => 'nullable|exists:product_variations,id',
            'subtotal' => 'required|numeric',
            'tax_amount' => 'nullable|numeric',
            'total' => 'required|numeric',
            'paid_amount' => 'required|numeric',
            'payment_method' => 'required|in:cash,card,upi',
        ]);

        try {
            DB::beginTransaction();

            // Generate invoice number
            $lastSale = Sale::latest('id')->first();
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(($lastSale ? $lastSale->id + 1 : 1), 4, '0', STR_PAD_LEFT);

            // Create sale
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'cashier_id' => Auth::id(),
                'subtotal' => $request->subtotal,
                'tax_amount' => $request->tax_amount ?? 0,
                'product_discount' => $request->product_discount ?? 0,
                'extra_discount' => $request->extra_discount ?? 0,
                'coupon_discount' => $request->coupon_discount ?? 0,
                'total' => $request->total,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->change_amount ?? 0,
                'payment_method' => $request->payment_method,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
            ]);

            // Create sale items and update product/variation quantities
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                
                // Check if variation is used
                if (isset($item['product_variation_id']) && $item['product_variation_id']) {
                    $variation = \App\Models\ProductVariation::find($item['product_variation_id']);
                    
                    if (!$variation || $variation->quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for {$product->name} ({$variation->name})");
                    }

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'gst_rate' => $item['gst_rate'] ?? 0,
                        'gst_amount' => $item['gst_amount'] ?? 0,
                        'subtotal' => $item['subtotal'],
                        'product_variation_id' => $item['product_variation_id'],
                        'variation_name' => $item['variation_name'] ?? $variation->name,
                    ]);

                    // Update variation quantity
                    $variation->decrement('quantity', $item['quantity']);
                } else {
                    if ($product->quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for {$product->name}");
                    }

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'gst_rate' => $item['gst_rate'] ?? 0,
                        'gst_amount' => $item['gst_amount'] ?? 0,
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Update product quantity
                    $product->decrement('quantity', $item['quantity']);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale completed successfully',
                'sale' => $sale,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function mySales(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'all'); // daily, weekly, monthly, all
        
        // If admin, show all sales, if cashier, show only their sales
        $salesQuery = Sale::with(['cashier', 'items.product']);
        
        if ($user->role === 'cashier') {
            $salesQuery->where('cashier_id', $user->id);
        }
        
        // Apply date filter
        switch ($filter) {
            case 'daily':
                $salesQuery->whereDate('created_at', today());
                break;
            case 'weekly':
                $salesQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'monthly':
                $salesQuery->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                break;
        }
        
        $sales = $salesQuery->latest()->paginate(20);
        
        // Calculate totals (without pagination)
        $totalsQuery = Sale::query();
        if ($user->role === 'cashier') {
            $totalsQuery->where('cashier_id', $user->id);
        }
        
        // Apply date filter to totals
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
        $chartDays = $filter === 'monthly' ? 30 : ($filter === 'weekly' ? 7 : 7);
        $dailySalesQuery = Sale::selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays($chartDays - 1));
        
        if ($user->role === 'cashier') {
            $dailySalesQuery->where('cashier_id', $user->id);
        }
        
        // Apply filter to chart
        switch ($filter) {
            case 'daily':
                $dailySalesQuery->whereDate('created_at', today());
                $chartDays = 1;
                break;
            case 'weekly':
                $dailySalesQuery->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                $chartDays = 7;
                break;
            case 'monthly':
                $dailySalesQuery->whereMonth('created_at', now()->month)
                               ->whereYear('created_at', now()->year);
                $chartDays = 30;
                break;
        }
        
        $dailySales = $dailySalesQuery->groupBy('date')->orderBy('date')->get();
        
        // Fill missing dates
        $dailyLabels = [];
        $dailyAmounts = [];
        $dailyCounts = [];
        
        if ($filter === 'daily') {
            $dailyLabels[] = 'Today';
            $sale = $dailySales->first();
            $dailyAmounts[] = $sale ? $sale->total : 0;
            $dailyCounts[] = $sale ? $sale->count : 0;
        } else {
            for ($i = $chartDays - 1; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $dailyLabels[] = now()->subDays($i)->format('M d');
                $sale = $dailySales->firstWhere('date', $date);
                $dailyAmounts[] = $sale ? $sale->total : 0;
                $dailyCounts[] = $sale ? $sale->count : 0;
            }
        }
        
        $settings = Setting::first();
        
        return view('pos.my-sales', compact(
            'sales', 
            'totalSales', 
            'totalTransactions',
            'dailyLabels',
            'dailyAmounts',
            'dailyCounts',
            'settings',
            'filter'
        ));
    }

    public function viewInvoice(Sale $sale)
    {
        // Check if cashier can view this sale
        if (Auth::user()->role === 'cashier' && $sale->cashier_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this invoice.');
        }
        
        $sale->load(['cashier', 'items.product']);
        $settings = Setting::first();
        
        return view('pos.invoice-view', compact('sale', 'settings'));
    }

    public function printInvoice(Sale $sale, $format)
    {
        // Check if cashier can view this sale
        if (Auth::user()->role === 'cashier' && $sale->cashier_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this invoice.');
        }
        
        $sale->load(['cashier', 'items.product']);
        $settings = Setting::first();
        
        if ($format === 'thermal') {
            return view('pos.invoice-thermal', compact('sale', 'settings'));
        } elseif ($format === 'a4') {
            return view('pos.invoice-a4', compact('sale', 'settings'));
        }
        
        abort(404, 'Invalid print format');
    }
}
