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
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();                 // title / headline
            $table->text('description')->nullable();           // subtitle / paragraph
            $table->string('link')->nullable();                // CTA link
            $table->string('button_text')->nullable();         // CTA text (optional)
            $table->string('background_image')->nullable();    // full hero background
            $table->string('image')->nullable();               // foreground card image
            $table->integer('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
