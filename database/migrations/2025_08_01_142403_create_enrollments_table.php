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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();

            // Student -> Many Enrollments
            $table->unsignedBigInteger('student_id');  

            // Slot -> One Enrollment
            $table->unsignedBigInteger('slot_id')->unique(); 

            $table->timestamps();

            // Foreign Keys
            $table->foreign('student_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');

            $table->foreign('slot_id')
                  ->references('id')->on('slots')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};

    /**
     * Reverse the migrations.
     */
   

?>
