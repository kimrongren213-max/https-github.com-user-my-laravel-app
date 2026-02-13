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
    Schema::create('promotions', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        
        // ✅ កែទៅជា discount (ដើម្បីដាក់បានទាំង % និង $)
        $table->decimal('discount', 10, 2); 
        
        $table->string('type'); // percent ឬ fixed
        $table->date('start_date');
        $table->date('end_date');
        $table->string('image')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};