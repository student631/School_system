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
    Schema::table('subjects', function (Blueprint $table) {
        $table->unsignedBigInteger('class_id')->after('name');
        $table->foreign('class_id')
              ->references('id')->on('classes')
              ->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('subjects', function (Blueprint $table) {
        $table->dropForeign(['class_id']);
        $table->dropColumn('class_id');
    });
}


    /**
     * Reverse the migrations.
     */
  
};
?>