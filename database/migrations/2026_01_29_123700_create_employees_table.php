<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // ឈ្មោះពេញ
            
            // ភ្ជាប់ទៅ Positions Table (ត្រូវតែមាន Positions មុន)
            $table->foreignId('position_id')->constrained('positions')->onDelete('cascade');
            
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->date('start_date');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};