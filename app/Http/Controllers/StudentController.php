<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function completeCourse($courseId)
    {
        $user = auth()->user();

        $user->enrolled_courses()->updateExistingPivot($courseId, [
            'is_completed' => true
        ]);

        return response()->json(['message' => 'Course marked as completed!']);
    }
    // --- WALLET & PAYMENT ---
    public function enrollWithWallet(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);

        $user = Auth::user();
        $course = \App\Models\Course::findOrFail($request->course_id);

        // Check if user has enough money (321.98 >= course price)
        if ($user->wallet < $course->price) {
            return response()->json(['message' => 'Insufficient balance in your wallet'], 402);
        }

        try {
            return \DB::transaction(function () use ($user, $course) {
                // 1. Deduct the amount
                $user->wallet -= $course->price;
                $user->save();

                // 2. Attach the course to the student
                $user->enrolledCourses()->attach($course->id);

                // 3. Return success with new balance for the alert
                return response()->json([
                    'success' => true,
                    'message' => 'Payment Successful!',
                    'new_balance' => $user->wallet,
                    'course_name' => $course->title
                ]);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'System error during deduction'], 500);
        }
    }
    public function topUp(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string' 
        ]);

        $user = Auth::user();
        $user->wallet += $request->amount;
        $user->save();

        return response()->json([
            'message' => "Successfully topped up via {$request->payment_method}",
            'new_balance' => $user->wallet
        ]);
    }

    // --- ENROLLMENT ---
    public function enroll(Request $request, $courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        if ($user->enrolledCourses()->where('course_id', $courseId)->exists()) {
            return response()->json(['message' => 'Already enrolled'], 400);
        }

        if ($user->wallet < $course . price) {
            return response()->json(['message' => 'Insufficient balance'], 400);
        }

        $user->wallet -= $course->price;
        $user->save();
        $user->enrolledCourses()->attach($courseId);

        return response()->json(['message' => 'Enrolled successfully', 'balance' => $user->wallet]);
    }

    // --- QUIZZES & ASSIGNMENTS ---
    public function submitQuiz(Request $request, $courseId)
    {
        $user = Auth::user();

        $request->validate([
            'score' => 'required|integer|min:0|max:100',
        ]);

        $user->enrolledCourses()->updateExistingPivot(
            $courseId,
            [
                'quiz_score'   => $request->score,
                'is_completed' => $request->score >= 50, 
            ]
        );

        return response()->json([
            'message' => 'Quiz score saved successfully',
            'quiz_score' => $request->score,
        ]);
    }

    public function submitAssignment(Request $request, $courseId)
    {
        $request->validate(['submission_link' => 'required|url']);

        $submission = Submission::create([
            'user_id' => Auth::id(),
            'course_id' => $courseId,
            'submission_link' => $request->submission_link,
            'status' => 'PENDING'
        ]);

        return response()->json($submission);
    }

    public function downloadCertificate($courseId)
    {
        $user = Auth::user();

        $enrollment = $user->enrolledCourses()->where('course_id', $courseId)->first();

        if (!$enrollment) {
            return response()->json(['message' => 'You are not enrolled in this course.'], 404);
        }

        $submission = Submission::where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->first();

        if ($enrollment->pivot->quiz_score < 50) {
            return response()->json(['message' => 'Quiz score too low (Required: 50+)'], 403);
        }

        if (!$submission || $submission->status !== 'GRADED') {
            return response()->json(['message' => 'Your final assignment must be graded first.'], 403);
        }

        if (!$enrollment->pivot->is_completed) {
            return response()->json(['message' => 'Course is not marked as completed yet.'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'student_name' => $user->name,
                'course_name'  => $enrollment->title,
                'completion_date' => $enrollment->pivot->updated_at->format('M d, Y'),
                'grade'        => $submission->grade,
                'certificate_no' => 'CERT-' . strtoupper(substr(md5($user->id . $courseId), 0, 8))
            ]
        ]);
    }
}
