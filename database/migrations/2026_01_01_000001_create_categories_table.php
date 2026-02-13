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
    // ដាក់លក្ខខណ្ឌ៖ បើមិនទាន់មាន Table ឈ្មោះ categories ទេ ទើបបង្កើត
    if (!Schema::hasTable('categories')) {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }

    // ធ្វើដូចគ្នាសម្រាប់ Table ផ្សេងទៀតក្នុង File នេះ
}


public function down(): void
{
    Schema::dropIfExists('categories');
}
};
