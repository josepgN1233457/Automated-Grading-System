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
        Schema::create('assign_class_teacher', function (Blueprint $table) {
            $table->id(); // Auto-increment ID
            $table->unsignedBigInteger('class_id')->nullable(); // Foreign key for class
            $table->unsignedBigInteger('teacher_id')->nullable(); // Foreign key for teacher
            $table->tinyInteger('status')->default(0); // Status (default 0)
            $table->tinyInteger('is_delete')->default(0); // Is delete flag (default 0)
            $table->unsignedBigInteger('created_by')->nullable(); // ID of creator
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assign_class_teacher');
    }
};
