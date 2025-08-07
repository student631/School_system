<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// 👇 Don't forget to import related models
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Slot;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'subject_id',
        'slot_id'
    ];

    // ✅ Student relationship
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // ✅ Class relationship
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    // ✅ Subject relationship
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    // ✅ Slot relationship
    public function slot()
    {
        return $this->belongsTo(Slot::class, 'slot_id');
    }
}
