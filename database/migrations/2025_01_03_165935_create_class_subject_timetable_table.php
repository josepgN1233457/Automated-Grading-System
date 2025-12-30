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
        Schema::create('class_subject_timetable', function (Blueprint $table) {
            $table->increments('id'); // Auto-increment primary key
            $table->integer('class_id')->nullable(); // Foreign key for class
            $table->integer('subject_id')->nullable(); // Foreign key for subject
            $table->integer('week_id')->nullable(); // Reference for week
            $table->string('start_time', 25)->nullable(); // Start time
            $table->string('end_time', 25)->nullable(); // End time
            $table->string('room_number', 255)->nullable(); // Room number
            $table->timestamps(); // Created at and Updated at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_subject_timetable');
    }
};
