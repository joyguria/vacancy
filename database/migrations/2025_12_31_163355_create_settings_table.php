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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->onDelete('cascade'); 
            $table->string('exam_medium', 20);
            $table->string('exam_subject', 20);
            $table->string('exam_center', 20);
            $table->string('exam_level', 20);
            $table->string('teaching_class', 20);
            $table->string('institute', 100)->nullable();
            $table->decimal('exam_fee', 5,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
