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
    Schema::create('slots', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('teacher_id'); // user with role teacher
        $table->unsignedBigInteger('subject_id'); // subject assign
        $table->string('day');                   // e.g. Monday
        $table->time('start_time');
        $table->time('end_time');
        $table->boolean('is_off')->default(false); // agar teacher off hai
        $table->timestamps();

        // foreign keys
        $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('slots');
}


    /**
     * Reverse the migrations.
     */
   
};
