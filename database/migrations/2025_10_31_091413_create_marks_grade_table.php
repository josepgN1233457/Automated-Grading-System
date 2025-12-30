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
        Schema::create('marks_grade', function (Blueprint $table) {
            $table->id();
            $table->string('name', 25)->nullable(); // Grade name (e.g., A, B, C)
            $table->integer('percent_from')->default(0); // Minimum percentage
            $table->integer('percent_to')->default(0); // Maximum percentage
            $table->integer('created_by')->nullable(); // User ID who created the record
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marks_grade_models');
    }
};
