<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Mark extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'marks';

    protected $fillable = [
        'course_id',
        'student_id',
        'teacher_id',
        'mark',
        'grade',
        'remarks',
    ];
}