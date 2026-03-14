<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function myCourses()
    {
        return response()->json(
            Auth::user()->teacherCourses()
                ->with(['lessons', 'quizzes'])
                ->withCount(['lessons', 'quizzes'])
                ->get()
        );
    }

    public function showCourse($id)
    {
        $course = Auth::user()->teacherCourses()
            ->with(['lessons', 'quizzes'])
            ->findOrFail($id);
        return response()->json($course);
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        $course = Auth::user()->teacherCourses()->create($validated);
        return response()->json($course, 201);
    }

    public function updateCourse(Request $request, $id)
    {
        $course = Auth::user()->teacherCourses()->findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);
        return response()->json($course);
    }

    public function deleteCourse($id)
    {
        $course = Auth::user()->teacherCourses()->findOrFail($id);

        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();
        return response()->json(['message' => 'Course deleted']);
    }

    public function addLesson(Request $request, $courseId)
    {
        $course = Auth::user()->teacherCourses()->findOrFail($courseId);
        $lesson = $course->lessons()->create($request->all());
        return response()->json($lesson, 201);
    }

    public function deleteLesson($id)
    {
        $lesson = Lesson::whereHas('course', function ($q) {
            $q->where('teacher_id', Auth::id());
        })->findOrFail($id);

        $lesson->delete();
        return response()->json(['message' => 'Lesson removed']);
    }

    public function addQuiz(Request $request, $courseId)
    {
        $course = Auth::user()->teacherCourses()->findOrFail($courseId);
        $quiz = $course->quizzes()->create($request->all());
        return response()->json($quiz, 201);
    }

    public function viewEnrolledStudents($courseId)
    {
        $course = Auth::user()->teacherCourses()->with('students')->findOrFail($courseId);
        return response()->json($course->students);
    }

    public function viewSubmissions()
    {
       
        $submissions = Submission::with(['user', 'course'])
            ->whereHas('course', function ($q) {
                $q->where('teacher_id', Auth::id());
            })->get();

        return response()->json($submissions);
    }


    public function gradeAssignment(Request $request, $submissionId)
    {
        $request->validate(['grade' => 'required|string']);

        $submission = Submission::whereHas('course', function ($q) {
            $q->where('teacher_id', Auth::id());
        })->findOrFail($submissionId);

        $submission->update([
            'grade' => $request->grade,
            'status' => 'GRADED'
        ]);

        return response()->json(['message' => 'Assignment graded', 'submission' => $submission]);
    }
}
