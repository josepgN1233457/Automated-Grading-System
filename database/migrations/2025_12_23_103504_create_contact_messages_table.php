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
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();

            // User info
            $table->string('name');
            $table->string('email');
            $table->string('phone', 50);

            // Class selected by user
            $table->unsignedBigInteger('class_id')->nullable();

            // Message content
            $table->text('message');

            $table->timestamps();

            // Optional foreign key (safe)
            $table->foreign('class_id')
                  ->references('id')
                  ->on('class')
                  ->nullOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
