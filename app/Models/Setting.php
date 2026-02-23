<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'store_name',
        'store_logo',
        'currency',
        'currency_code',
        'invoice_format',
        'gst_number',
        'store_address',
        'store_phone',
        'store_email',
        'tax_percentage',
    ];

    protected $casts = [
        'tax_percentage' => 'decimal:2',
    ];
}
