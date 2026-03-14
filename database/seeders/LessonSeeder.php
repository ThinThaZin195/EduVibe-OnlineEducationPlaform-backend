<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::all();

        $lessonsData = [
            // Web Development Course
            [
                'course_title' => 'Introduction to Web Development',
                'lessons' => [
                    ['title' => 'What is HTML?', 'video_url' => 'https://example.com/html-intro.mp4', 'order_index' => 1],
                    ['title' => 'HTML Elements and Tags', 'video_url' => 'https://example.com/html-elements.mp4', 'order_index' => 2],
                    ['title' => 'CSS Fundamentals', 'video_url' => 'https://example.com/css-basics.mp4', 'order_index' => 3],
                    ['title' => 'CSS Layout and Positioning', 'video_url' => 'https://example.com/css-layout.mp4', 'order_index' => 4],
                    ['title' => 'JavaScript Basics', 'video_url' => 'https://example.com/js-basics.mp4', 'order_index' => 5],
                    ['title' => 'DOM Manipulation', 'video_url' => 'https://example.com/dom-manipulation.mp4', 'order_index' => 6],
                    ['title' => 'Building Interactive Websites', 'video_url' => 'https://example.com/interactive-sites.mp4', 'order_index' => 7],
                ]
            ],
            // Python Course
            [
                'course_title' => 'Advanced Python Programming',
                'lessons' => [
                    ['title' => 'Python Data Structures', 'video_url' => 'https://example.com/python-data-structures.mp4', 'order_index' => 1],
                    ['title' => 'Object-Oriented Programming', 'video_url' => 'https://example.com/oop-python.mp4', 'order_index' => 2],
                    ['title' => 'Exception Handling', 'video_url' => 'https://example.com/exception-handling.mp4', 'order_index' => 3],
                    ['title' => 'File I/O Operations', 'video_url' => 'https://example.com/file-io.mp4', 'order_index' => 4],
                    ['title' => 'Working with APIs', 'video_url' => 'https://example.com/apis-python.mp4', 'order_index' => 5],
                    ['title' => 'Database Integration', 'video_url' => 'https://example.com/database-python.mp4', 'order_index' => 6],
                ]
            ],
            // Data Science Course
            [
                'course_title' => 'Data Science Fundamentals',
                'lessons' => [
                    ['title' => 'Introduction to Data Science', 'video_url' => 'https://example.com/data-science-intro.mp4', 'order_index' => 1],
                    ['title' => 'Python for Data Analysis', 'video_url' => 'https://example.com/python-data-analysis.mp4', 'order_index' => 2],
                    ['title' => 'Data Cleaning and Preprocessing', 'video_url' => 'https://example.com/data-cleaning.mp4', 'order_index' => 3],
                    ['title' => 'Exploratory Data Analysis', 'video_url' => 'https://example.com/eda.mp4', 'order_index' => 4],
                    ['title' => 'Statistical Analysis', 'video_url' => 'https://example.com/statistics.mp4', 'order_index' => 5],
                    ['title' => 'Introduction to Machine Learning', 'video_url' => 'https://example.com/ml-intro.mp4', 'order_index' => 6],
                    ['title' => 'Building Your First ML Model', 'video_url' => 'https://example.com/first-ml-model.mp4', 'order_index' => 7],
                ]
            ],
            // React Native Course
            [
                'course_title' => 'Mobile App Development with React Native',
                'lessons' => [
                    ['title' => 'React Native Setup', 'video_url' => 'https://example.com/react-native-setup.mp4', 'order_index' => 1],
                    ['title' => 'Components and JSX', 'video_url' => 'https://example.com/rn-components.mp4', 'order_index' => 2],
                    ['title' => 'State Management', 'video_url' => 'https://example.com/rn-state.mp4', 'order_index' => 3],
                    ['title' => 'Navigation in React Native', 'video_url' => 'https://example.com/rn-navigation.mp4', 'order_index' => 4],
                    ['title' => 'API Integration', 'video_url' => 'https://example.com/rn-api.mp4', 'order_index' => 5],
                    ['title' => 'Local Storage', 'video_url' => 'https://example.com/rn-storage.mp4', 'order_index' => 6],
                ]
            ],
            // Database Course
            [
                'course_title' => 'Database Design and SQL',
                'lessons' => [
                    ['title' => 'Database Fundamentals', 'video_url' => 'https://example.com/db-fundamentals.mp4', 'order_index' => 1],
                    ['title' => 'SQL Basics', 'video_url' => 'https://example.com/sql-basics.mp4', 'order_index' => 2],
                    ['title' => 'Database Design Principles', 'video_url' => 'https://example.com/db-design.mp4', 'order_index' => 3],
                    ['title' => 'Normalization', 'video_url' => 'https://example.com/normalization.mp4', 'order_index' => 4],
                    ['title' => 'Advanced SQL Queries', 'video_url' => 'https://example.com/advanced-sql.mp4', 'order_index' => 5],
                    ['title' => 'Indexes and Performance', 'video_url' => 'https://example.com/indexes-performance.mp4', 'order_index' => 6],
                ]
            ],
            // Machine Learning Course
            [
                'course_title' => 'Machine Learning with TensorFlow',
                'lessons' => [
                    ['title' => 'ML Fundamentals', 'video_url' => 'https://example.com/ml-fundamentals.mp4', 'order_index' => 1],
                    ['title' => 'Neural Networks Basics', 'video_url' => 'https://example.com/neural-networks.mp4', 'order_index' => 2],
                    ['title' => 'TensorFlow Introduction', 'video_url' => 'https://example.com/tensorflow-intro.mp4', 'order_index' => 3],
                    ['title' => 'Building Neural Networks', 'video_url' => 'https://example.com/building-nn.mp4', 'order_index' => 4],
                    ['title' => 'Training and Optimization', 'video_url' => 'https://example.com/training-optimization.mp4', 'order_index' => 5],
                    ['title' => 'Computer Vision with CNNs', 'video_url' => 'https://example.com/cnn-vision.mp4', 'order_index' => 6],
                    ['title' => 'Model Deployment', 'video_url' => 'https://example.com/model-deployment.mp4', 'order_index' => 7],
                ]
            ],
            // Cybersecurity Course
            [
                'course_title' => 'Cybersecurity Essentials',
                'lessons' => [
                    ['title' => 'Cybersecurity Overview', 'video_url' => 'https://example.com/cybersecurity-overview.mp4', 'order_index' => 1],
                    ['title' => 'Network Security', 'video_url' => 'https://example.com/network-security.mp4', 'order_index' => 2],
                    ['title' => 'Cryptography Basics', 'video_url' => 'https://example.com/cryptography.mp4', 'order_index' => 3],
                    ['title' => 'Web Application Security', 'video_url' => 'https://example.com/web-security.mp4', 'order_index' => 4],
                    ['title' => 'Ethical Hacking', 'video_url' => 'https://example.com/ethical-hacking.mp4', 'order_index' => 5],
                    ['title' => 'Security Best Practices', 'video_url' => 'https://example.com/security-practices.mp4', 'order_index' => 6],
                ]
            ],
            // DevOps Course
            [
                'course_title' => 'DevOps and CI/CD',
                'lessons' => [
                    ['title' => 'DevOps Principles', 'video_url' => 'https://example.com/devops-principles.mp4', 'order_index' => 1],
                    ['title' => 'Version Control with Git', 'video_url' => 'https://example.com/git-devops.mp4', 'order_index' => 2],
                    ['title' => 'Docker Fundamentals', 'video_url' => 'https://example.com/docker-fundamentals.mp4', 'order_index' => 3],
                    ['title' => 'CI/CD Pipelines', 'video_url' => 'https://example.com/ci-cd-pipelines.mp4', 'order_index' => 4],
                    ['title' => 'Kubernetes Basics', 'video_url' => 'https://example.com/kubernetes-basics.mp4', 'order_index' => 5],
                    ['title' => 'Cloud Deployment', 'video_url' => 'https://example.com/cloud-deployment.mp4', 'order_index' => 6],
                    ['title' => 'Monitoring and Logging', 'video_url' => 'https://example.com/monitoring-logging.mp4', 'order_index' => 7],
                ]
            ],
        ];

        foreach ($lessonsData as $courseData) {
            $course = $courses->where('title', $courseData['course_title'])->first();
            if ($course) {
                foreach ($courseData['lessons'] as $lessonData) {
                    Lesson::create([
                        'course_id' => $course->id,
                        'title' => $lessonData['title'],
                        'video_url' => $lessonData['video_url'],
                        'order_index' => $lessonData['order_index'],
                    ]);
                }
            }
        }
    }
}
