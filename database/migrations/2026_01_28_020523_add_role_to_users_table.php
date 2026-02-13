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
        Schema::table('users', function (Blueprint $table) {
            // បន្ថែម Column 'role' បន្ទាប់ពី 'email'
            // default('customer') មានន័យថា បើមិនកំណត់ទេ ឱ្យធ្វើជា customer
            $table->string('role')->default('customer')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // លុប Column role វិញនៅពេល Rollback
            $table->dropColumn('role');
        });
    }
};