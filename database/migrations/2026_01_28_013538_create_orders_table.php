<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // 1. Table: Orders (ព័ត៌មាននៃការកុម្ម៉ង់សរុប)
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // អ្នកទិញ
        $table->string('phone');
        $table->text('address');
        $table->decimal('total_amount', 10, 2);
        $table->string('status')->default('pending'); // pending, completed, cancelled
        $table->timestamps();
    });

    // 2. Table: Order Items (លម្អិតមុខទំនិញនីមួយៗ)
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
        $table->foreignId('product_id')->constrained('products');
        $table->string('product_name');
        $table->integer('quantity');
        $table->decimal('price', 10, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
