<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{

    public function index(Request $request)
    {
        $users = User::when($request->role, function ($q) use ($request) {
            return $q->where('role', $request->role);
        })->get();

        return response()->json($users);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:STUDENT,TEACHER,ADMIN',
            'age' => 'required|integer',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['wallet'] = 0;
        $user = User::create($data);
        return response()->json($user, 201);
    }

    public function showUser($id)
    {
        return response()->json(User::with(['enrolledCourses', 'teacherCourses', 'submissions'])->findOrFail($id));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'string',
            'email' => 'email|unique:users,email,' . $id,
            'role' => 'in:STUDENT,TEACHER,ADMIN',
            'age' => 'integer',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return response()->json($user);
    }

    public function destroyUser($id)
    {
        User::findOrFail($id)->delete();
        return response()->json(['message' => 'User deleted successfully']);
    }

    public function storeCourse(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'teacher_id' => 'required|exists:users,id',
            'assignment_instructions' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course = Course::create($data);
        return response()->json($course, 201);
    }

    public function updateCourse(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $data = $request->validate([
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'price' => 'numeric',
            'teacher_id' => 'exists:users,id',
            'assignment_instructions' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('image')) {

            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);
        return response()->json($course);
    }
    public function destroyCourse($id)
    {
        $course = Course::findOrFail($id);
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        $course->delete();
        return response()->json(['message' => 'Course deleted successfully']);
    }
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string',
            'content' => 'required|string'
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject' => $request->subject,
            'content' => $request->content
        ]);

        return response()->json(['message' => 'Sent successfully', 'data' => $message]);
    }

    public function getInbox()
    {
        return response()->json(Message::where('receiver_id', Auth::id())->with('sender')->latest()->get());
    }
    public function storeNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'target_audience' => 'required|in:ALL,TEACHERS,STUDENTS,PARENTS'
        ]);

        $notification = Notification::create([
            'title' => $request->title,
            'content' => $request->content,
            'target_audience' => $request->target_audience,
            'creator_id' => Auth::id()
        ]);

        return response()->json(['message' => 'Notification created', 'data' => $notification]);
    }
    public function generateStudentReport(Request $request)
    {
        $students = User::where('role', 'STUDENT')
            ->with(['enrolledCourses'])
            ->when($request->course_id, function ($q) use ($request) {
                $q->whereHas('enrolledCourses', fn($sq) => $sq->where('course_id', $request->course_id));
            })->get();

        return response()->json($students);
    }

    public function generateAssessmentReport()
    {
        return response()->json(Submission::with(['user', 'course'])->latest()->get());
    }

    public function viewAllSystemData()
    {
        return response()->json([
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'total_students' => User::where('role', 'STUDENT')->count(),
            'total_teachers' => User::where('role', 'TEACHER')->count(),
            'system_revenue' => User::sum('wallet'),
        ]);
    }
}
