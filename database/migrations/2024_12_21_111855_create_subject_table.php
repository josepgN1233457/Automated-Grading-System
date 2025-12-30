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
        Schema::create('subject', function (Blueprint $table) {
            $table->id(); // id: AUTO_INCREMENT, UNSIGNED
            $table->string('name', 255)->nullable(); // name: varchar(255), NULLABLE
            $table->string('type', 255)->nullable(); // type: varchar(255), NULLABLE
            $table->unsignedInteger('created_by')->nullable(); // created_by: int(11), NULLABLE
            $table->tinyInteger('status')->default(0); // status: tinyint(4), DEFAULT 0 (0: active, 1: inactive)
            $table->tinyInteger('is_delete')->default(0)->comment('0:not deleted, 1:deleted');
            $table->timestamps(); // created_at and updated_at: timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject');
    }
};
