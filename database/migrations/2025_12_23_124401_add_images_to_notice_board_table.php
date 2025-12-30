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
        Schema::table('notice_board', function (Blueprint $table) {
            $table->string('event_image')->nullable()->after('message');
            $table->string('table_image')->nullable()->after('event_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notice_board', function (Blueprint $table) {
            $table->dropColumn(['event_image', 'table_image']);
        });
    }
};
