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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->onDelete('cascade'); 
            $table->string('village', 50);   
            $table->string('ward_no', 10);   
            $table->string('panchayat', 50);   
            $table->string('post_office', 50);   
            $table->string('police_station', 50);   
            $table->string('block', 50);   
            $table->string('district', 30);   
            $table->string('state', 30);   
            $table->mediumInteger('pin_code');   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
