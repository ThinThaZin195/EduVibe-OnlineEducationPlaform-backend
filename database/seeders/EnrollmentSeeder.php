<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'STUDENT')->get();
        $courses = Course::all();

        // Enroll students in various courses with different completion statuses
        $enrollments = [
            // Alice Cooper enrollments
            ['student_email' => 'alice.cooper@student.com', 'course_title' => 'Introduction to Web Development', 'quiz_score' => 85, 'is_completed' => true],
            ['student_email' => 'alice.cooper@student.com', 'course_title' => 'Data Science Fundamentals', 'quiz_score' => null, 'is_completed' => false],
            ['student_email' => 'alice.cooper@student.com', 'course_title' => 'Mobile App Development with React Native', 'quiz_score' => 92, 'is_completed' => true],

            // Bob Wilson enrollments
            ['student_email' => 'bob.wilson@student.com', 'course_title' => 'Advanced Python Programming', 'quiz_score' => 78, 'is_completed' => true],
            ['student_email' => 'bob.wilson@student.com', 'course_title' => 'Machine Learning with TensorFlow', 'quiz_score' => null, 'is_completed' => false],
            ['student_email' => 'bob.wilson@student.com', 'course_title' => 'Database Design and SQL', 'quiz_score' => 88, 'is_completed' => true],

            // Carol Davis enrollments
            ['student_email' => 'carol.davis@student.com', 'course_title' => 'Introduction to Web Development', 'quiz_score' => 95, 'is_completed' => true],
            ['student_email' => 'carol.davis@student.com', 'course_title' => 'Cybersecurity Essentials', 'quiz_score' => 82, 'is_completed' => true],
            ['student_email' => 'carol.davis@student.com', 'course_title' => 'DevOps and CI/CD', 'quiz_score' => null, 'is_completed' => false],

            // Daniel Brown enrollments
            ['student_email' => 'daniel.brown@student.com', 'course_title' => 'Data Science Fundamentals', 'quiz_score' => 90, 'is_completed' => true],
            ['student_email' => 'daniel.brown@student.com', 'course_title' => 'Machine Learning with TensorFlow', 'quiz_score' => 87, 'is_completed' => true],
            ['student_email' => 'daniel.brown@student.com', 'course_title' => 'Advanced Python Programming', 'quiz_score' => null, 'is_completed' => false],

            // Emma Taylor enrollments
            ['student_email' => 'emma.taylor@student.com', 'course_title' => 'Mobile App Development with React Native', 'quiz_score' => 89, 'is_completed' => true],
            ['student_email' => 'emma.taylor@student.com', 'course_title' => 'Database Design and SQL', 'quiz_score' => 91, 'is_completed' => true],
            ['student_email' => 'emma.taylor@student.com', 'course_title' => 'Cybersecurity Essentials', 'quiz_score' => null, 'is_completed' => false],

            // Frank Miller enrollments
            ['student_email' => 'frank.miller@student.com', 'course_title' => 'DevOps and CI/CD', 'quiz_score' => 86, 'is_completed' => true],
            ['student_email' => 'frank.miller@student.com', 'course_title' => 'Introduction to Web Development', 'quiz_score' => 93, 'is_completed' => true],
            ['student_email' => 'frank.miller@student.com', 'course_title' => 'Advanced Python Programming', 'quiz_score' => 79, 'is_completed' => true],

            // Grace Lee enrollments
            ['student_email' => 'grace.lee@student.com', 'course_title' => 'Data Science Fundamentals', 'quiz_score' => null, 'is_completed' => false],
            ['student_email' => 'grace.lee@student.com', 'course_title' => 'Mobile App Development with React Native', 'quiz_score' => 84, 'is_completed' => true],
            ['student_email' => 'grace.lee@student.com', 'course_title' => 'Machine Learning with TensorFlow', 'quiz_score' => null, 'is_completed' => false],

            // Henry Garcia enrollments
            ['student_email' => 'henry.garcia@student.com', 'course_title' => 'Cybersecurity Essentials', 'quiz_score' => 88, 'is_completed' => true],
            ['student_email' => 'henry.garcia@student.com', 'course_title' => 'DevOps and CI/CD', 'quiz_score' => 85, 'is_completed' => true],
            ['student_email' => 'henry.garcia@student.com', 'course_title' => 'Database Design and SQL', 'quiz_score' => 92, 'is_completed' => true],
        ];

        foreach ($enrollments as $enrollment) {
            $student = $students->where('email', $enrollment['student_email'])->first();
            $course = $courses->where('title', $enrollment['course_title'])->first();

            if ($student && $course) {
                $student->enrolledCourses()->attach($course->id, [
                    'quiz_score' => $enrollment['quiz_score'],
                    'is_completed' => $enrollment['is_completed'],
                ]);
            }
        }
    }
}
