<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'wallet', 'age'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'wallet' => 'decimal:2',
    ];


    public function teacherCourses() {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function enrolledCourses() {
        return $this->belongsToMany(Course::class, 'course_user')->withPivot('quiz_score', 'is_completed');
    }

    public function submissions() {
        return $this->hasMany(Submission::class, 'user_id');
    }

    public function receivedMessages() {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function createdNotifications() {
        return $this->hasMany(Notification::class, 'creator_id');
    }
}