<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $table = 'wtid_academy_lessons';

    protected $fillable = [
        'set_id',
        'name',
        'order',
    ];

    public function set()
    {
        return $this->belongsTo(CourseSet::class, 'set_id');
    }

    public function contents()
    {
        return $this->hasMany(LessonContent::class, 'lesson_id')->orderBy('order');
    }

    public function completedByUsers()
    {
        return $this->hasMany(CompletedLesson::class, 'lesson_id');
    }
}
