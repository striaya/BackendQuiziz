<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'wtid_academy_courses';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_published',
    ];

    public function sets()
    {
        return $this->hasMany(CourseSet::class, 'course_id')->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
