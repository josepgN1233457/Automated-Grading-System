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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('name', 255);
            $table->string('last_name', 255)->nullable();
            $table->string('email', 255)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255);
            $table->string('remember_token', 100)->nullable();
            $table->string('admission_number', 255)->nullable();
            $table->string('roll_number', 50)->nullable();
            $table->unsignedInteger('class_id')->nullable();
            $table->string('gender', 12)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('mobile_number', 255)->nullable();
            $table->date('admission_date')->nullable();
            $table->string('profile_pic', 255)->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->string('height', 20)->nullable();
            $table->string('weight', 20)->nullable();
            $table->string('occupation', 255)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('permanent_address', 255)->nullable();
            $table->string('qualification', 255)->nullable();
            $table->string('note', 255)->nullable();
            $table->string('work_experience', 255)->nullable();
            $table->string('marital_status', 255)->nullable(); // Added this field
            $table->tinyInteger('user_type')->comment('1:admin, 2:teacher, 3:student, 4:parent');
            $table->tinyInteger('is_delete')->default(0)->comment('0:not deleted, 1:deleted');
            $table->tinyInteger('status')->default(0)->comment('0:active, 1:inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
