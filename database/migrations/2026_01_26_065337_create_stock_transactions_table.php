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
    Schema::create('stock_transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('product_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // អ្នកធ្វើប្រតិបត្តិការ
        $table->enum('type', ['in', 'out', 'sale', 'return', 'broken', 'transfer']); // ប្រភេទប្រតិបត្តិការ
        $table->integer('qty'); // ចំនួន (អាចបូក ឬ ដក)
        $table->string('note')->nullable(); // កំណត់ហេតុ
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
