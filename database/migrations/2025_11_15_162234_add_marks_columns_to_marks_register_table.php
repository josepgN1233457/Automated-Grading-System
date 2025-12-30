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
        Schema::table('marks_register', function (Blueprint $table) {
            if (!Schema::hasColumn('marks_register', 'full_marks')) {
                $table->integer('full_marks')->default(0)->after('exam');
            }

            if (!Schema::hasColumn('marks_register', 'passing_mark')) {
                $table->integer('passing_mark')->default(0)->after('full_marks');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marks_register', function (Blueprint $table) {
            if (Schema::hasColumn('marks_register', 'full_marks')) {
                $table->dropColumn('full_marks');
            }

            if (Schema::hasColumn('marks_register', 'passing_mark')) {
                $table->dropColumn('passing_mark');
            }
        });
    }
};
