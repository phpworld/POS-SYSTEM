<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'unit_type',
        'unit_value',
        'unit',
        'price',
        'old_price',
        'gst_rate',
        'quantity',
        'sku',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'unit_value' => 'decimal:2',
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'gst_rate' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
