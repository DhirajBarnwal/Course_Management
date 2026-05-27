<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Enrollment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'enrollments';

    protected $fillable = [
        'course_id',
        'student_id',
        'teacher_id',
        'status',
        'requested_at',
        'reviewed_at',
        'rejection_reason',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'reviewed_at'  => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING  = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    // Get the student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', '_id');
    }

    // Get the course
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', '_id');
    }

    // Get the teacher
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id', '_id');
    }

    // Scope: only pending
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // Scope: only approved
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }
}