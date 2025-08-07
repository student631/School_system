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
    Schema::disableForeignKeyConstraints();
    Schema::dropIfExists('enrollments');
    Schema::enableForeignKeyConstraints();
}

public function down(): void
{
    // Agar zarurat ho to yahan dobara create kar sakti ho
}


    /**
     * Reverse the migrations.
     */
 
};
