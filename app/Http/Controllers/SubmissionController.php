<?php
namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function store(Request $request, $courseId)
    {
        $request->validate([
            'submission_link' => 'required|url',
        ]);

        $submission = Submission::create([
            'user_id' => Auth::id(),
            'course_id' => $courseId,
            'submission_link' => $request->submission_link,
            'status' => 'PENDING',
        ]);

        return response()->json([
            'message' => 'Assignment submitted successfully!',
            'submission' => $submission
        ], 201);
    }
    public function index()
    {
        $courseIds = Auth::user()->teacherCourses()->pluck('id');
        $submissions = Submission::whereIn('course_id', $courseIds)
            ->with(['student', 'course'])
            ->get();

        return response()->json($submissions);
    }
    public function grade(Request $request, $id)
    {
        $request->validate([
            'grade' => 'required|string|max:5', 
        ]);

        $submission = Submission::findOrFail($id);
        
        if ($submission->course->teacher_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $submission->update([
            'grade' => $request->grade,
            'status' => 'GRADED',
        ]);

        return response()->json([
            'message' => 'Grade updated successfully!',
            'submission' => $submission
        ]);
    }
}