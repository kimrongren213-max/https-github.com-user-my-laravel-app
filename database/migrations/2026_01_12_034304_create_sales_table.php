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
    // 1. តារាងវិក្កយបត្រ (Sales)
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique();
        $table->foreignId('user_id')->constrained(); // អ្នកលក់
        $table->decimal('total_amount', 10, 2);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('final_total', 10, 2);
        $table->string('payment_type')->default('cash'); // cash, qr
        $table->timestamps();
    });

    // 2. តារាងលម្អិតការលក់ (Sale Details)
    Schema::create('sale_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sale_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained();
        $table->integer('qty');
        $table->decimal('price', 10, 2);
        $table->decimal('subtotal', 10, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ត្រូវលុប sale_details មុន sales ព្រោះវាមានទំនាក់ទំនង Foreign Key
        Schema::dropIfExists('sale_details');
        Schema::dropIfExists('sales');
    }
};