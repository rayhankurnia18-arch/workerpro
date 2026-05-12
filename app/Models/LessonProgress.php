<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    protected $fillable = ['user_id', 'module_slug', 'lesson_number', 'is_completed', 'completed_at'];
    protected $casts = ['is_completed' => 'boolean', 'completed_at' => 'datetime'];
}
