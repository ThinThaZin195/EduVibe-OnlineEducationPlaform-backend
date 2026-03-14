<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    CourseController,
    TeacherController,
    AdminController,
    StudentController,
    LessonController,
    WalletController
};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{id}', [CourseController::class, 'show']);


/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // --- User Profile & Global Notifications ---
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/notifications', [AdminController::class, 'viewNotifications']);

    // --- Wallet Management (Logic combined into WalletController) ---
    Route::prefix('wallet')->group(function () {
        Route::post('/top-up', [WalletController::class, 'topup']);
    });

    // --- Course & Lesson Interaction ---
    Route::prefix('courses')->group(function () {
        Route::post('/{id}/enroll', [CourseController::class, 'enroll']);
        Route::get('/{courseId}/lessons/{lessonId}', [LessonController::class, 'show']);
        Route::get('/{courseId}/next-lesson/{currentOrder}', [LessonController::class, 'next']);
        Route::get('/{id}/quiz', [CourseController::class, 'getQuiz']);
    });

    Route::post('/lessons/{lessonId}/complete', [LessonController::class, 'complete']);
    Route::post('/submissions', [CourseController::class, 'submitAssignment']);

    /*
    |--------------------------------------------------------------------------
    | Student Role Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('student')->group(function () {
        Route::get('/enrolled', [CourseController::class, 'myEnrolledCourses']); // For "My Courses" page
        Route::post('/courses/{id}/quiz', [StudentController::class, 'submitQuiz']);
        Route::post('/courses/{id}/assignment', [StudentController::class, 'submitAssignment']);
        Route::get('/courses/{id}/certificate', [StudentController::class, 'downloadCertificate']);
        Route::post('/enroll-with-wallet', [StudentController::class, 'enrollWithWallet']);
    });

    /*
    |--------------------------------------------------------------------------
    | Teacher Role Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')
        ->prefix('teacher')
        ->group(function () {

            // Course Management
            Route::get('/courses', [TeacherController::class, 'myCourses']);
            Route::post('/courses', [TeacherController::class, 'storeCourse']);
            Route::get('/courses/{id}', [TeacherController::class, 'showCourse']);
            Route::put('/courses/{id}', [TeacherController::class, 'updateCourse']);
            Route::delete('/courses/{id}', [TeacherController::class, 'deleteCourse']);

            // Lessons & Quizzes
            Route::post('/courses/{courseId}/lessons', [TeacherController::class, 'addLesson']);
            Route::delete('/lessons/{id}', [TeacherController::class, 'deleteLesson']);
            Route::post('/courses/{courseId}/quizzes', [TeacherController::class, 'addQuiz']);

            // Grading
            Route::get('/courses/{courseId}/students', [TeacherController::class, 'viewEnrolledStudents']);
            Route::get('/submissions', [TeacherController::class, 'viewSubmissions']);
            Route::patch('/submissions/{submissionId}/grade', [TeacherController::class, 'gradeAssignment']);
        });


    /*
    |--------------------------------------------------------------------------
    | Admin Role Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        // System Data & Users
        Route::get('/system-data', [AdminController::class, 'viewAllSystemData']);
        Route::apiResource('users', AdminController::class)->except(['destroy']);
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser']);

        // Admin Course Overrides
        Route::post('/courses', [AdminController::class, 'storeCourse']);
        Route::put('/courses/{id}', [AdminController::class, 'updateCourse']);
        Route::delete('/courses/{id}', [AdminController::class, 'destroyCourse']);


        // Messages
        Route::prefix('messages')->group(function () {
            Route::post('/send', [AdminController::class, 'sendMessage']);
            Route::get('/inbox', [AdminController::class, 'getInbox']);
            Route::delete('/{id}', [AdminController::class, 'deleteMessage']);
            Route::get('/search', [AdminController::class, 'searchMessages']);
        });

        // Notifications
        Route::prefix('notifications')->group(function () {
            Route::post('/', [AdminController::class, 'storeNotification']);
            Route::put('/{id}', [AdminController::class, 'updateNotification']);
            Route::delete('/{id}', [AdminController::class, 'deleteNotification']);
        });

        // Reports
        Route::prefix('reports')->group(function () {
            Route::get('/students', [AdminController::class, 'generateStudentReport']);
            Route::get('/courses', [AdminController::class, 'generateCourseReport']);
            Route::get('/assessments', [AdminController::class, 'generateAssessmentReport']);
            Route::get('/users', [AdminController::class, 'generateUserReport']);
        });
    });
});
