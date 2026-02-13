<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // ✅ បន្ថែមជួរឈរ stock ទៅក្នុង products
            // default(0) មានន័យថាបើមិនដាក់អីទេ វានឹងស្មើ 0
            $table->integer('stock')->default(0)->after('name'); 
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stock');
        });
    }
};