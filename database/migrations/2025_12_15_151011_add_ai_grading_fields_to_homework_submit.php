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
        Schema::table('homework_submit', function (Blueprint $table) {
            $table->integer('ai_score')->nullable();
            $table->integer('final_score')->nullable();
            $table->boolean('ai_graded')->default(false);
            $table->boolean('ai_approved')->default(false);

            $table->json('ai_sections')->nullable();
            $table->json('ai_explain_trace')->nullable();

            $table->integer('plagiarism_percent')->nullable();
            $table->string('plagiarism_action')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homework_submit', function (Blueprint $table) {
            $table->dropColumn([
                        'ai_score',
                        'final_score',
                        'ai_graded',
                        'ai_approved',
                        'ai_sections',
                        'ai_explain_trace',
                        'plagiarism_percent',
                        'plagiarism_action'
                    ]);
        });
    }
};
