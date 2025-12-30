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
        Schema::create('exam', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255); // VARCHAR(255)
            $table->string('note', 200)->nullable(); // VARCHAR(200), nullable
            $table->unsignedBigInteger('created_by'); // INT, not null
            $table->tinyInteger('is_delete')->default(0); // TINYINT(1), default 0
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam');
    }
};
