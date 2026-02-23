<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(20);
        $settings = Setting::first();
        return view('admin.products.index', compact('products', 'settings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $settings = Setting::first();
        return view('admin.products.create', compact('categories', 'settings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'item_code' => 'required|string|unique:products,item_code',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'gst_rate' => 'required|numeric|min:0|max:100',
            'quantity' => 'required|integer|min:0',
            'alert_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'variations' => 'nullable|array',
            'variations.*.name' => 'required_with:variations|string',
            'variations.*.unit_type' => 'required_with:variations|string',
            'variations.*.unit_value' => 'required_with:variations|numeric|min:0',
            'variations.*.unit' => 'required_with:variations|string',
            'variations.*.price' => 'required_with:variations|numeric|min:0',
            'variations.*.old_price' => 'nullable|numeric|min:0',
            'variations.*.gst_rate' => 'required_with:variations|numeric|min:0|max:100',
            'variations.*.quantity' => 'required_with:variations|integer|min:0',
            'variations.*.is_default' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $validated['image'] = $imagePath;
            }

            $product = Product::create($validated);

            // Create variations if provided
            if ($request->has('variations') && is_array($request->variations)) {
                foreach ($request->variations as $index => $variationData) {
                    ProductVariation::create([
                        'product_id' => $product->id,
                        'name' => $variationData['name'],
                        'unit_type' => $variationData['unit_type'],
                        'unit_value' => $variationData['unit_value'],
                        'unit' => $variationData['unit'],
                        'price' => $variationData['price'],
                        'old_price' => $variationData['old_price'] ?? null,
                        'gst_rate' => $variationData['gst_rate'] ?? 0,
                        'quantity' => $variationData['quantity'],
                        'sku' => $product->item_code . '-' . strtoupper(substr($variationData['unit'], 0, 2)) . $variationData['unit_value'],
                        'is_default' => isset($variationData['is_default']) && $variationData['is_default'] ? true : ($index === 0),
                        'is_active' => true,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create product: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category', 'stockMovements');
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $settings = Setting::first();
        $product->load('variations');
        return view('admin.products.edit', compact('product', 'categories', 'settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'item_code' => 'required|string|unique:products,item_code,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'gst_rate' => 'required|numeric|min:0|max:100',
            'quantity' => 'required|integer|min:0',
            'alert_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'variations' => 'nullable|array',
            'variations.*.id' => 'nullable|exists:product_variations,id',
            'variations.*.name' => 'required_with:variations|string|max:255',
            'variations.*.unit_type' => 'required_with:variations|in:weight,piece,volume',
            'variations.*.unit_value' => 'required_with:variations|numeric|min:0',
            'variations.*.unit' => 'required_with:variations|string|max:50',
            'variations.*.price' => 'required_with:variations|numeric|min:0',
            'variations.*.old_price' => 'nullable|numeric|min:0',
            'variations.*.gst_rate' => 'required_with:variations|numeric|min:0|max:100',
            'variations.*.quantity' => 'required_with:variations|integer|min:0',
            'variations.*.is_default' => 'nullable|boolean',
            'variations.*.is_active' => 'nullable|boolean',
            'variations.*._delete' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                
                $imagePath = $request->file('image')->store('products', 'public');
                $validated['image'] = $imagePath;
            }

            $product->update($validated);

            // Handle variations
            if ($request->has('variations')) {
                $existingVariationIds = [];

                foreach ($request->variations as $variationData) {
                    // Skip if marked for deletion
                    if (isset($variationData['_delete']) && $variationData['_delete']) {
                        if (isset($variationData['id'])) {
                            ProductVariation::find($variationData['id'])?->delete();
                        }
                        continue;
                    }

                    // Generate SKU
                    $sku = strtoupper($product->item_code . '-' . $variationData['unit_type'][0] . $variationData['unit_value']);

                    $variationDataToSave = [
                        'product_id' => $product->id,
                        'name' => $variationData['name'],
                        'unit_type' => $variationData['unit_type'],
                        'unit_value' => $variationData['unit_value'],
                        'unit' => $variationData['unit'],
                        'price' => $variationData['price'],
                        'old_price' => $variationData['old_price'] ?? null,
                        'gst_rate' => $variationData['gst_rate'] ?? 0,
                        'quantity' => $variationData['quantity'],
                        'sku' => $sku,
                        'is_default' => isset($variationData['is_default']) && $variationData['is_default'] ? true : false,
                        'is_active' => isset($variationData['is_active']) && $variationData['is_active'] ? true : false,
                    ];

                    if (isset($variationData['id']) && $variationData['id']) {
                        // Update existing variation
                        $variation = ProductVariation::find($variationData['id']);
                        if ($variation) {
                            $variation->update($variationDataToSave);
                            $existingVariationIds[] = $variation->id;
                        }
                    } else {
                        // Create new variation
                        $newVariation = ProductVariation::create($variationDataToSave);
                        $existingVariationIds[] = $newVariation->id;
                    }
                }

                // Delete variations that are no longer present
                $product->variations()->whereNotIn('id', $existingVariationIds)->delete();
            }

            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
