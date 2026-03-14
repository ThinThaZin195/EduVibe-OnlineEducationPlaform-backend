<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class SubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'STUDENT')->get();
        $courses = Course::all();

        $submissions = [
            // Alice Cooper submissions
            [
                'student_email' => 'alice.cooper@student.com',
                'course_title' => 'Introduction to Web Development',
                'submission_link' => 'https://github.com/alicecooper/portfolio-website',
                'status' => 'GRADED',
                'grade' => 'A',
            ],
            [
                'student_email' => 'alice.cooper@student.com',
                'course_title' => 'Mobile App Development with React Native',
                'submission_link' => 'https://github.com/alicecooper/task-manager-app',
                'status' => 'GRADED',
                'grade' => 'A-',
            ],

            // Bob Wilson submissions
            [
                'student_email' => 'bob.wilson@student.com',
                'course_title' => 'Advanced Python Programming',
                'submission_link' => 'https://github.com/bobwilson/task-manager-cli',
                'status' => 'GRADED',
                'grade' => 'B+',
            ],
            [
                'student_email' => 'bob.wilson@student.com',
                'course_title' => 'Database Design and SQL',
                'submission_link' => 'https://github.com/bobwilson/ecommerce-schema',
                'status' => 'GRADED',
                'grade' => 'A',
            ],

            // Carol Davis submissions
            [
                'student_email' => 'carol.davis@student.com',
                'course_title' => 'Introduction to Web Development',
                'submission_link' => 'https://github.com/caroldavis/personal-portfolio',
                'status' => 'GRADED',
                'grade' => 'A+',
            ],
            [
                'student_email' => 'carol.davis@student.com',
                'course_title' => 'Cybersecurity Essentials',
                'submission_link' => 'https://github.com/caroldavis/security-audit-report',
                'status' => 'GRADED',
                'grade' => 'B+',
            ],

            // Daniel Brown submissions
            [
                'student_email' => 'daniel.brown@student.com',
                'course_title' => 'Data Science Fundamentals',
                'submission_link' => 'https://github.com/danielbrown/data-analysis-project',
                'status' => 'GRADED',
                'grade' => 'A',
            ],
            [
                'student_email' => 'daniel.brown@student.com',
                'course_title' => 'Machine Learning with TensorFlow',
                'submission_link' => 'https://github.com/danielbrown/house-price-predictor',
                'status' => 'GRADED',
                'grade' => 'A-',
            ],

            // Emma Taylor submissions
            [
                'student_email' => 'emma.taylor@student.com',
                'course_title' => 'Mobile App Development with React Native',
                'submission_link' => 'https://github.com/emmataylor/task-app-react-native',
                'status' => 'GRADED',
                'grade' => 'A',
            ],
            [
                'student_email' => 'emma.taylor@student.com',
                'course_title' => 'Database Design and SQL',
                'submission_link' => 'https://github.com/emmataylor/complex-database-design',
                'status' => 'GRADED',
                'grade' => 'A+',
            ],

            // Frank Miller submissions
            [
                'student_email' => 'frank.miller@student.com',
                'course_title' => 'DevOps and CI/CD',
                'submission_link' => 'https://github.com/frankmiller/ci-cd-pipeline',
                'status' => 'GRADED',
                'grade' => 'B+',
            ],
            [
                'student_email' => 'frank.miller@student.com',
                'course_title' => 'Introduction to Web Development',
                'submission_link' => 'https://github.com/frankmiller/web-portfolio',
                'status' => 'GRADED',
                'grade' => 'A',
            ],
            [
                'student_email' => 'frank.miller@student.com',
                'course_title' => 'Advanced Python Programming',
                'submission_link' => 'https://github.com/frankmiller/advanced-python-app',
                'status' => 'PENDING',
                'grade' => null,
            ],

            // Grace Lee submissions
            [
                'student_email' => 'grace.lee@student.com',
                'course_title' => 'Mobile App Development with React Native',
                'submission_link' => 'https://github.com/gracelee/mobile-task-app',
                'status' => 'GRADED',
                'grade' => 'B+',
            ],

            // Henry Garcia submissions
            [
                'student_email' => 'henry.garcia@student.com',
                'course_title' => 'Cybersecurity Essentials',
                'submission_link' => 'https://github.com/henrygarcia/cyber-security-report',
                'status' => 'GRADED',
                'grade' => 'A',
            ],
            [
                'student_email' => 'henry.garcia@student.com',
                'course_title' => 'DevOps and CI/CD',
                'submission_link' => 'https://github.com/henrygarcia/devops-pipeline-setup',
                'status' => 'GRADED',
                'grade' => 'A-',
            ],
            [
                'student_email' => 'henry.garcia@student.com',
                'course_title' => 'Database Design and SQL',
                'submission_link' => 'https://github.com/henrygarcia/advanced-db-design',
                'status' => 'PENDING',
                'grade' => null,
            ],
        ];

        foreach ($submissions as $submissionData) {
            $student = $students->where('email', $submissionData['student_email'])->first();
            $course = $courses->where('title', $submissionData['course_title'])->first();

            if ($student && $course) {
                Submission::create([
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                    'submission_link' => $submissionData['submission_link'],
                    'status' => $submissionData['status'],
                    'grade' => $submissionData['grade'],
                ]);
            }
        }
    }
}
