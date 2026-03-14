<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Quiz;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use \Illuminate\Database\Console\Seeds\WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear all existing data in reverse order of dependencies
        Schema::disableForeignKeyConstraints();

        Payment::query()->delete();
        Submission::query()->delete();
        DB::table('course_user')->delete(); // enrollment pivot table
        Quiz::query()->delete();
        Lesson::query()->delete();
        Course::query()->delete();
        Message::query()->delete();
        Notification::query()->delete();
        User::query()->delete();

        Schema::enableForeignKeyConstraints();

        // Seed all data in correct order
        $this->call([
            UserSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            QuizSeeder::class,
            EnrollmentSeeder::class,
            SubmissionSeeder::class,
            MessageSeeder::class,
            NotificationSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
