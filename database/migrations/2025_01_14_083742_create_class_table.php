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
        Schema::create('class', function (Blueprint $table) {
            $table->id(); // id: AUTO_INCREMENT, UNSIGNED
            $table->string('name', 255)->nullable(); // name: varchar(255), NULLABLE
            $table->integer('amount')->default(0); // amount: int(11), DEFAULT 0
            $table->tinyInteger('status')->default(0); // status: tinyint(4), DEFAULT 0 (0: active, 1: inactive)
            $table->boolean('is_delete')->default(0); // is_delete: tinyint(4), DEFAULT 0 (0: not deleted, 1: deleted)
            $table->unsignedInteger('created_by')->nullable(); // created_by: int(11), NULLABLE
            $table->dateTime('created_at')->nullable(); // created_at: datetime, NULLABLE
            $table->dateTime('updated_at')->nullable(); // updated_at: datetime, NULLABLE
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class');
    }
};
