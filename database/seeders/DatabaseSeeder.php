<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Slot;
use App\Models\Enrollment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Classes
        $class10 = ClassModel::create(['name' => '10th']);
        $class9  = ClassModel::create(['name' => '9th']);
        $class8  = ClassModel::create(['name' => '8th']);

        // Teachers
        $teacher1 = User::create([
            'name' => 'Ali Teacher',
            'email' => 'teacher1@test.com',
            'password' => bcrypt('123456'),
            'role' => 'teacher',
            'class_id' => $class10->id
        ]);
        $teacher2 = User::create([
            'name' => 'Ayesha Teacher',
            'email' => 'teacher2@test.com',
            'password' => bcrypt('123456'),
            'role' => 'teacher',
            'class_id' => $class9->id
        ]);
        $teacher3 = User::create([
            'name' => 'Bilal Teacher',
            'email' => 'teacher3@test.com',
            'password' => bcrypt('123456'),
            'role' => 'teacher',
            'class_id' => $class8->id
        ]);

        // Students
        $student1 = User::create([
            'name' => 'Sara Student',
            'email' => 'student1@test.com',
            'password' => bcrypt('123456'),
            'role' => 'student',
            'class_id' => $class10->id
        ]);
        $student2 = User::create([
            'name' => 'Ahmed Student',
            'email' => 'student2@test.com',
            'password' => bcrypt('123456'),
            'role' => 'student',
            'class_id' => $class9->id
        ]);
        $student3 = User::create([
            'name' => 'Nimra Student',
            'email' => 'student3@test.com',
            'password' => bcrypt('123456'),
            'role' => 'student',
            'class_id' => $class8->id
        ]);

        // Subjects
        $subject1 = Subject::create(['name' => 'Mathematics', 'class_id' => $class10->id]);
        $subject2 = Subject::create(['name' => 'Science', 'class_id' => $class9->id]);
        $subject3 = Subject::create(['name' => 'English', 'class_id' => $class8->id]);

        // Slots
        Slot::create([
            'teacher_id' => $teacher1->id,
            'subject_id' => $subject1->id,
            'class_id' => $class10->id,
            'day' => 'Monday',
            'start_time' => '09:00:00',
            'end_time' => '10:00:00'
        ]);
        Slot::create([
            'teacher_id' => $teacher2->id,
            'subject_id' => $subject2->id,
            'class_id' => $class9->id,
            'day' => 'Tuesday',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00'
        ]);
        Slot::create([
            'teacher_id' => $teacher3->id,
            'subject_id' => $subject3->id,
            'class_id' => $class8->id,
            'day' => 'Wednesday',
            'start_time' => '11:00:00',
            'end_time' => '12:00:00'
        ]);
    }
}
