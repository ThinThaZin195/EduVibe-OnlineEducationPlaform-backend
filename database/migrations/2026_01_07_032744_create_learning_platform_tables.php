<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. USERS (Added Role, Wallet, and Age)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('STUDENT'); 
            $table->decimal('wallet', 10, 2)->default(0.00);
            $table->integer('age')->default(18);
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. COURSES (Link to Teacher)
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable(); 
            $table->text('assignment_instructions')->nullable();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. LESSONS (Video Content)
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('video_url');
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        // 4. QUIZZES (Questions and Answers)
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('question');
            $table->json('options'); // Store as ['Choice A', 'Choice B', ...]
            $table->integer('correct_answer'); // Index (0, 1, 2...)
            $table->timestamps();
        });

        // 5. ENROLLMENTS (Pivot Table: Links Students to Courses)
        Schema::create('course_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->integer('quiz_score')->nullable(); // Percentage
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });

        // 6. SUBMISSIONS (Assignments for Teachers to Grade)
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Studen
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('submission_link'); 
            $table->enum('status', ['PENDING', 'GRADED'])->default('PENDING');
            $table->string('grade')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('course_user');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('users');
    }
};