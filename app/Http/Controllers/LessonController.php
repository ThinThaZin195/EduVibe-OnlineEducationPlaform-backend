<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    public function show($courseId, $lessonId)
    {
        $user = Auth::user();
        if (!$user->enrolledCourses()->where('course_id', $courseId)->exists()) {
            return response()->json(['error' => 'You must enroll to view this content.'], 403);
        }
        $lesson = Lesson::where('course_id', $courseId)
                        ->findOrFail($lessonId);

        return response()->json($lesson);
    }
    public function complete(Request $request, $lessonId)
    {
        $user = Auth::user();
        $user->completedLessons()->syncWithoutDetaching([$lessonId]);

        return response()->json(['message' => 'Lesson marked as completed.']);
    }

    public function next($courseId, $currentOrderIndex)
    {
        $nextLesson = Lesson::where('course_id', $courseId)
                            ->where('order_index', '>', $currentOrderIndex)
                            ->orderBy('order_index', 'asc')
                            ->first();

        if (!$nextLesson) {
            return response()->json(['message' => 'Course completed! Proceed to Quiz.']);
        }

        return response()->json($nextLesson);
    }
}