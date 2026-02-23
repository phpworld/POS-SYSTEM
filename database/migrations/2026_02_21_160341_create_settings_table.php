<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name')->default('Grostore POS');
            $table->string('store_logo')->nullable();
            $table->string('currency')->default('₹');
            $table->string('currency_code')->default('INR');
            $table->enum('invoice_format', ['a4', 'thermal'])->default('thermal');
            $table->string('gst_number')->nullable();
            $table->string('store_address')->nullable();
            $table->string('store_phone')->nullable();
            $table->string('store_email')->nullable();
            $table->decimal('tax_percentage', 5, 2)->default(0);
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            'store_name' => 'Grostore POS',
            'currency' => '₹',
            'currency_code' => 'INR',
            'invoice_format' => 'thermal',
            'tax_percentage' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
