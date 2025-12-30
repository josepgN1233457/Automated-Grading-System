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
        Schema::create('class_subject', function (Blueprint $table) {
            $table->id(); // id: AUTO_INCREMENT, UNSIGNED
            $table->unsignedInteger('class_id')->nullable(); // class_id: int(11), NULLABLE
            $table->unsignedInteger('subject_id')->nullable(); // subject_id: int(11), NULLABLE
            $table->unsignedInteger('created_by')->nullable(); // created_by: int(11), NULLABLE
            $table->tinyInteger('is_delete')->default(0)->comment('0:not deleted, 1:deleted');
            $table->tinyInteger('status')->default(0); // status: tinyint(4), DEFAULT 0
            $table->timestamps(); // created_at and updated_at: timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_subject');
    }
};
