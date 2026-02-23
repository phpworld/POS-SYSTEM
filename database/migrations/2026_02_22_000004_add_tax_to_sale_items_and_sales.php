<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->decimal('gst_rate', 5, 2)->default(0)->after('price');
            $table->decimal('gst_amount', 10, 2)->default(0)->after('gst_rate');
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->decimal('tax_amount', 10, 2)->default(0)->after('subtotal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn(['gst_rate', 'gst_amount']);
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn('tax_amount');
        });
    }
};
