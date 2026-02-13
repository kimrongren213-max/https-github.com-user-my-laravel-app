<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->integer('points')->default(0); // ពិន្ទុសន្សំ
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('members');
    }
};
