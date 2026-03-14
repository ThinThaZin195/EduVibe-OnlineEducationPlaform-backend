<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title', 'image','description', 'price', 'teacher_id', 'assignment_instructions'];

public function teacher() {
    return $this->belongsTo(User::class, 'teacher_id');
}

public function lessons() {
    return $this->hasMany(Lesson::class);
}

public function quizzes() {
    return $this->hasMany(Quiz::class);
}

public function students()
{
    return $this->belongsToMany(User::class, 'course_user')
        ->withPivot('quiz_score', 'is_completed')
        ->withTimestamps();
}

}
