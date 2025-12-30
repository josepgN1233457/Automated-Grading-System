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
        Schema::create('student_add_fees', function (Blueprint $table) {
            $table->bigIncrements('id');                 // 1. id (Primary, UNSIGNED)

            $table->integer('student_id')->nullable();   // 2. student_id
            $table->integer('class_id')->nullable();     // 3. class_id

            $table->integer('total_amount')->default(0);     // 4. total_amount
            $table->integer('paid_amount')->default(0);      // 5. paid_amount
            $table->integer('remaining_amount')->default(0); // 6. remaining_amount

            $table->string('payment_type')->nullable();  // 7. payment_type
            $table->text('remark')->nullable();          // 8. remark

            $table->tinyInteger('is_payment')->default(0);   // 9. is_payment

            $table->integer('created_by')->nullable();   // 10. created_by

            $table->dateTime('created_at')->nullable();  // 11. created_at
            $table->dateTime('updated_at')->nullable();  // 12. updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_add_fees');
    }
};
