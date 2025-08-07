<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('enrollments', 'class_id')) {
                $table->unsignedBigInteger('class_id')->after('student_id');
                $table->foreign('class_id')
                      ->references('id')->on('classes')
                      ->onDelete('cascade');
            }

            if (!Schema::hasColumn('enrollments', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->after('class_id');
                $table->foreign('subject_id')
                      ->references('id')->on('subjects')
                      ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            if (Schema::hasColumn('enrollments', 'subject_id')) {
                $table->dropForeign(['subject_id']);
                $table->dropColumn('subject_id');
            }

            if (Schema::hasColumn('enrollments', 'class_id')) {
                $table->dropForeign(['class_id']);
                $table->dropColumn('class_id');
            }
        });
    }
};
?>