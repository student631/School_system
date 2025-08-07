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
    Schema::create('enrollment_slot', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('enrollment_id');
        $table->unsignedBigInteger('slot_id');
        $table->timestamps();

        $table->foreign('enrollment_id')->references('id')->on('enrollments')->onDelete('cascade');
        $table->foreign('slot_id')->references('id')->on('slots')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('enrollment_slot');
}

    /**
     * Reverse the migrations.
     */
    // public function down(): void
    // {
    //     Schema::dropIfExists('enrollment_slot');
    // }
};
