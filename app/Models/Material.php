<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Material extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'materials';

    protected $fillable = [
        'course_id',
        'teacher_id',
        'title',
        'file_path',
        'file_name',
        'file_type',
    ];
}