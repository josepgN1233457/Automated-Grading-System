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
        Schema::create('grading_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('homework_submit_id');

            $table->string('action'); // AI_GRADED, TEACHER_EDITED, APPROVED
            $table->integer('before_score')->nullable();
            $table->integer('after_score')->nullable();

            $table->string('changed_by'); // AI or teacher name
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grading_audit_logs');
    }
};
