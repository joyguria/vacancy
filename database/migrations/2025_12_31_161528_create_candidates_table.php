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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('regno', 20)->unique();
            $table->string('name', 50);
            $table->string('parent_name', 50);
            $table->string('husband', 50);
            $table->date('dob');     
            $table->bigInteger('mobile');
            $table->bigInteger('whatsapp')->nullable();
            $table->string('email', 50);
            $table->string('adhaar', 20);
            $table->string('marital_status', 20);
            $table->string('category', 10);
            $table->string('gender', 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
