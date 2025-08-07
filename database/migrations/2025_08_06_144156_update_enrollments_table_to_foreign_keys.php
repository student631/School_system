<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            // Agar string columns hain to unko drop karo
            if (Schema::hasColumn('enrollments', 'student_name')) {
                $table->dropColumn(['student_name', 'class_name', 'subject_name', 'slot_detail']);
            }

            // Foreign key columns add karo (agar already nahi hain)
            if (!Schema::hasColumn('enrollments', 'student_id')) {
                $table->unsignedBigInteger('student_id')->after('id');
                $table->unsignedBigInteger('class_id')->after('student_id');
                $table->unsignedBigInteger('subject_id')->after('class_id');
                $table->unsignedBigInteger('slot_id')->after('subject_id');
            }

            // Foreign Keys
            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('slot_id')->references('id')->on('slots')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['class_id']);
            $table->dropForeign(['subject_id']);
            $table->dropForeign(['slot_id']);

            $table->dropColumn(['student_id', 'class_id', 'subject_id', 'slot_id']);

            // Wapis string columns add kar do (agar rollback ho)
            $table->string('student_name');
            $table->string('class_name');
            $table->string('subject_name');
            $table->string('slot_detail');
        });
    }
};
?>