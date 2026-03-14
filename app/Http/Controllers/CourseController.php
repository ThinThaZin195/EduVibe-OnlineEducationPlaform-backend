<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;

class CourseController extends Controller
{
    public function index()
    {
        return Course::with(['teacher', 'lessons', 'quizzes'])->get();
    }

    public function show($id)
    {
        $course = Course::with([
            'teacher',
            'lessons' => function ($query) {
                $query->orderBy('order_index', 'asc');
            },
            'quizzes'
        ])->findOrFail($id);

        return response()->json($course);
    }

    public function enroll(Request $request, $id)
    {
        $user = auth()->user();
        $course = Course::findOrFail($id);
        $method = $request->payment_method;

        if ($method === 'card' && $user->age < 18) {
            return response()->json(['error' => 'Under 18s must use wallet funds.'], 403);
        }

        if ($method === 'wallet') {
            if ($user->wallet < $course->price) {
                return response()->json(['error' => 'Insufficient wallet balance. Please top up.'], 400);
            }
            $user->decrement('wallet', $course->price);
        }

        $user->enrolledCourses()->syncWithoutDetaching([$id]);

        Payment::create([
            'user_id'        => $user->id,
            'course_id'      => $course->id,
            'amount'         => $course->price,
            'method'         => $method,
            'type'           => 'purchase',
            'card_last_four' => $method === 'card' ? substr($request->card_number ?? '0000', -4) : null,
        ]);

        return response()->json([
            'message' => 'Enrollment successful!',
            'new_balance' => $user->wallet
        ]);
    }
    public function myEnrolledCourses()
    {
        $user = auth()->user();
        $courses = $user->enrolledCourses()
            ->with(['teacher']) 
            ->withCount('lessons') 
            ->latest()
            ->get();

        return response()->json($courses);
    }
    public function getQuiz($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }
        $quizzes = $course->quizzes; 

        return response()->json($quizzes);
    }
}
