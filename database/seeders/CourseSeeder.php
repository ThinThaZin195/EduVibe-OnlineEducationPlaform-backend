<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = User::where('role', 'TEACHER')->get();

        $courses = [
            [
                'title' => 'Introduction to Web Development',
                'description' => 'Learn the fundamentals of HTML, CSS, and JavaScript to build modern websites. This comprehensive course covers everything from basic markup to advanced JavaScript concepts.',
                'price' => 99.99,
                'image' => 'https://images.unsplash.com/photo-1542831371-29b0f74f9713?w=400',
                'assignment_instructions' => 'Create a personal portfolio website showcasing your skills. Include at least 5 pages with responsive design.',
                'teacher_id' => $teachers->where('email', 'sarah.johnson@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'Advanced Python Programming',
                'description' => 'Master Python programming with advanced concepts including data structures, algorithms, and object-oriented programming. Perfect for developers looking to level up their Python skills.',
                'price' => 149.99,
                'image' => 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=400',
                'assignment_instructions' => 'Build a command-line task management application with file persistence and advanced features.',
                'teacher_id' => $teachers->where('email', 'michael.chen@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'Data Science Fundamentals',
                'description' => 'Explore the world of data science with hands-on projects using Python, pandas, and machine learning. Learn to analyze data and build predictive models.',
                'price' => 199.99,
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400',
                'assignment_instructions' => 'Analyze a real-world dataset and create a comprehensive report with visualizations and insights.',
                'teacher_id' => $teachers->where('email', 'emily.rodriguez@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'Mobile App Development with React Native',
                'description' => 'Build cross-platform mobile applications using React Native. Learn to create native iOS and Android apps with a single codebase.',
                'price' => 129.99,
                'image' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=400',
                'assignment_instructions' => 'Develop a functional mobile app for task management with user authentication and cloud sync.',
                'teacher_id' => $teachers->where('email', 'david.thompson@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'Database Design and SQL',
                'description' => 'Learn database design principles, normalization, and advanced SQL queries. Master MySQL and PostgreSQL with real-world examples.',
                'price' => 89.99,
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=400',
                'assignment_instructions' => 'Design and implement a database schema for an e-commerce platform with complex relationships.',
                'teacher_id' => $teachers->where('email', 'sarah.johnson@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'Machine Learning with TensorFlow',
                'description' => 'Dive deep into machine learning with TensorFlow. Build neural networks, train models, and deploy AI applications.',
                'price' => 249.99,
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400',
                'assignment_instructions' => 'Create a machine learning model to predict house prices using real estate data.',
                'teacher_id' => $teachers->where('email', 'michael.chen@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'Cybersecurity Essentials',
                'description' => 'Learn fundamental cybersecurity concepts, ethical hacking techniques, and best practices for securing digital assets.',
                'price' => 179.99,
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400',
                'assignment_instructions' => 'Perform a security audit of a sample web application and provide recommendations.',
                'teacher_id' => $teachers->where('email', 'emily.rodriguez@eduvibe.com')->first()->id,
            ],
            [
                'title' => 'DevOps and CI/CD',
                'description' => 'Master DevOps practices, continuous integration, and deployment pipelines. Learn Docker, Kubernetes, and cloud platforms.',
                'price' => 159.99,
                'image' => 'https://images.unsplash.com/photo-1618477388954-7852f32655ec?w=400',
                'assignment_instructions' => 'Set up a complete CI/CD pipeline for a web application with automated testing and deployment.',
                'teacher_id' => $teachers->where('email', 'david.thompson@eduvibe.com')->first()->id,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
