<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Course extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'courses';

    protected $fillable = [
        'title',
        'description',
        'teacher_id',
        'created_by_teacher',
        'duration',
        'status',
        'course_limit',
        'enrollment_deadline',
        'enrolled_students',
    ];

    protected $casts = [
        'enrolled_students'   => 'array',
        'enrollment_deadline' => 'datetime',
        'course_limit'        => 'integer',
    ];

    // Get the teacher who owns this course
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id', '_id');
    }

    // Get all materials for this course
    public function materials()
    {
        return $this->hasMany(Material::class, 'course_id', '_id');
    }

    // Get all enrollments for this course
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'course_id', '_id');
    }

    // Check if a student is approved in this course
    public function isStudentApproved(string $studentId): bool
    {
        return Enrollment::where('course_id', (string) $this->_id)
                         ->where('student_id', $studentId)
                         ->where('status', 'approved')
                         ->exists();
    }

    // Check if course is accepting enrollments
    public function isOpen(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->enrollment_deadline && now()->gt($this->enrollment_deadline)) {
            return false;
        }

        if ($this->course_limit) {
            $approved = Enrollment::where('course_id', (string) $this->_id)
                                  ->where('status', 'approved')
                                  ->count();
            if ($approved >= $this->course_limit) {
                return false;
            }
        }

        return true;
    }
}