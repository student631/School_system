<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',       // new
        'class_id',   // new
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 🔹 Relation: har user ek class ka part hai
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    // 🔹 Agar teacher hai → slots
    public function slots()
    {
        return $this->hasMany(Slot::class, 'teacher_id');
    }

    // 🔹 Agar student hai → enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }
}
?>