<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::all();

        $quizzesData = [
            // Web Development Course
            [
                'course_title' => 'Introduction to Web Development',
                'quizzes' => [
                    [
                        'question' => 'What does HTML stand for?',
                        'options' => ['HyperText Markup Language', 'High Tech Modern Language', 'Home Tool Markup Language', 'Hyperlink and Text Markup Language'],
                        'correct_answer' => 0,
                    ],
                    [
                        'question' => 'Which tag is used to create a hyperlink in HTML?',
                        'options' => ['<link>', '<a>', '<href>', '<url>'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'What is the correct CSS syntax to change text color to red?',
                        'options' => ['color: red;', 'text-color: red;', 'font-color: red;', 'red: color;'],
                        'correct_answer' => 0,
                    ],
                ]
            ],
            // Python Course
            [
                'course_title' => 'Advanced Python Programming',
                'quizzes' => [
                    [
                        'question' => 'What is the output of: print(type([]))?',
                        'options' => ['<class \'list\'>', '<class \'array\'>', '<class \'tuple\'>', '<class \'dict\'>'],
                        'correct_answer' => 0,
                    ],
                    [
                        'question' => 'Which of these is NOT a Python data structure?',
                        'options' => ['List', 'Dictionary', 'Tuple', 'Array'],
                        'correct_answer' => 3,
                    ],
                    [
                        'question' => 'What does the \'self\' parameter represent in a class method?',
                        'options' => ['The class itself', 'The instance of the class', 'A static method', 'A global variable'],
                        'correct_answer' => 1,
                    ],
                ]
            ],
            // Data Science Course
            [
                'course_title' => 'Data Science Fundamentals',
                'quizzes' => [
                    [
                        'question' => 'Which library is primarily used for data manipulation in Python?',
                        'options' => ['NumPy', 'Pandas', 'Matplotlib', 'Scikit-learn'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'What does EDA stand for in data science?',
                        'options' => ['Electronic Data Analysis', 'Exploratory Data Analysis', 'Enhanced Data Analytics', 'Expert Data Assessment'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'Which of these is a supervised learning algorithm?',
                        'options' => ['K-means clustering', 'Linear Regression', 'Principal Component Analysis', 'DBSCAN'],
                        'correct_answer' => 1,
                    ],
                ]
            ],
            // React Native Course
            [
                'course_title' => 'Mobile App Development with React Native',
                'quizzes' => [
                    [
                        'question' => 'What is React Native primarily used for?',
                        'options' => ['Web development', 'Desktop applications', 'Mobile app development', 'Game development'],
                        'correct_answer' => 2,
                    ],
                    [
                        'question' => 'Which hook is used to manage state in functional components?',
                        'options' => ['useEffect', 'useState', 'useContext', 'useReducer'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'What does JSX stand for?',
                        'options' => ['JavaScript XML', 'JavaScript Extension', 'JSON XML', 'Java Syntax Extension'],
                        'correct_answer' => 0,
                    ],
                ]
            ],
            // Database Course
            [
                'course_title' => 'Database Design and SQL',
                'quizzes' => [
                    [
                        'question' => 'What does SQL stand for?',
                        'options' => ['Simple Query Language', 'Structured Query Language', 'Standard Question Language', 'System Query Language'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'Which SQL command is used to retrieve data from a database?',
                        'options' => ['INSERT', 'UPDATE', 'SELECT', 'DELETE'],
                        'correct_answer' => 2,
                    ],
                    [
                        'question' => 'What is database normalization?',
                        'options' => ['Making data case-sensitive', 'Organizing data to reduce redundancy', 'Encrypting database files', 'Compressing data'],
                        'correct_answer' => 1,
                    ],
                ]
            ],
            // Machine Learning Course
            [
                'course_title' => 'Machine Learning with TensorFlow',
                'quizzes' => [
                    [
                        'question' => 'What is TensorFlow primarily used for?',
                        'options' => ['Web development', 'Machine learning', 'Database management', 'Network security'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'What is a neural network?',
                        'options' => ['A type of database', 'A programming language', 'A computational model inspired by biological neural networks', 'A sorting algorithm'],
                        'correct_answer' => 2,
                    ],
                    [
                        'question' => 'What does CNN stand for in machine learning?',
                        'options' => ['Central Neural Network', 'Convolutional Neural Network', 'Computational Neural Network', 'Connected Neural Network'],
                        'correct_answer' => 1,
                    ],
                ]
            ],
            // Cybersecurity Course
            [
                'course_title' => 'Cybersecurity Essentials',
                'quizzes' => [
                    [
                        'question' => 'What is phishing?',
                        'options' => ['A type of fish', 'A cyber attack that uses disguised email', 'A network protocol', 'A programming language'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'What does HTTPS stand for?',
                        'options' => ['HyperText Transfer Protocol Secure', 'High Tech Transfer Protocol Standard', 'Hyperlink Transfer Protocol Secure', 'Home Transfer Protocol Standard'],
                        'correct_answer' => 0,
                    ],
                    [
                        'question' => 'What is encryption?',
                        'options' => ['Making data faster', 'Converting data into a secret code', 'Deleting data permanently', 'Copying data to multiple locations'],
                        'correct_answer' => 1,
                    ],
                ]
            ],
            // DevOps Course
            [
                'course_title' => 'DevOps and CI/CD',
                'quizzes' => [
                    [
                        'question' => 'What does CI/CD stand for?',
                        'options' => ['Continuous Integration/Continuous Deployment', 'Code Integration/Code Deployment', 'Continuous Improvement/Continuous Development', 'Computer Integration/Computer Deployment'],
                        'correct_answer' => 0,
                    ],
                    [
                        'question' => 'What is Docker used for?',
                        'options' => ['Version control', 'Containerization', 'Database management', 'Web hosting'],
                        'correct_answer' => 1,
                    ],
                    [
                        'question' => 'What is Kubernetes?',
                        'options' => ['A programming language', 'A container orchestration platform', 'A database system', 'A web framework'],
                        'correct_answer' => 1,
                    ],
                ]
            ],
        ];

        foreach ($quizzesData as $courseData) {
            $course = $courses->where('title', $courseData['course_title'])->first();
            if ($course) {
                foreach ($courseData['quizzes'] as $quizData) {
                    Quiz::create([
                        'course_id' => $course->id,
                        'question' => $quizData['question'],
                        'options' => $quizData['options'],
                        'correct_answer' => $quizData['correct_answer'],
                    ]);
                }
            }
        }
    }
}
