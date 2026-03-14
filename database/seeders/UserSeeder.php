<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@eduvibe.com',
            'password' => Hash::make('password'),
            'role' => 'ADMIN',
            'wallet' => 0.00,
            'age' => 35,
        ]);

        // Create Teachers
        $teachers = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@eduvibe.com',
                'password' => Hash::make('password'),
                'role' => 'TEACHER',
                'wallet' => 1500.00,
                'age' => 42,
            ],
            [
                'name' => 'Prof. Michael Chen',
                'email' => 'michael.chen@eduvibe.com',
                'password' => Hash::make('password'),
                'role' => 'TEACHER',
                'wallet' => 2200.00,
                'age' => 38,
            ],
            [
                'name' => 'Dr. Emily Rodriguez',
                'email' => 'emily.rodriguez@eduvibe.com',
                'password' => Hash::make('password'),
                'role' => 'TEACHER',
                'wallet' => 1800.00,
                'age' => 45,
            ],
            [
                'name' => 'Mr. David Thompson',
                'email' => 'david.thompson@eduvibe.com',
                'password' => Hash::make('password'),
                'role' => 'TEACHER',
                'wallet' => 1200.00,
                'age' => 29,
            ],
        ];

        foreach ($teachers as $teacher) {
            User::create($teacher);
        }

        // Create Students
        $students = [
            [
                'name' => 'Alice Cooper',
                'email' => 'alice.cooper@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 500.00,
                'age' => 22,
            ],
            [
                'name' => 'Bob Wilson',
                'email' => 'bob.wilson@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 750.00,
                'age' => 25,
            ],
            [
                'name' => 'Carol Davis',
                'email' => 'carol.davis@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 300.00,
                'age' => 21,
            ],
            [
                'name' => 'Daniel Brown',
                'email' => 'daniel.brown@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 600.00,
                'age' => 24,
            ],
            [
                'name' => 'Emma Taylor',
                'email' => 'emma.taylor@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 450.00,
                'age' => 23,
            ],
            [
                'name' => 'Frank Miller',
                'email' => 'frank.miller@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 800.00,
                'age' => 26,
            ],
            [
                'name' => 'Grace Lee',
                'email' => 'grace.lee@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 350.00,
                'age' => 20,
            ],
            [
                'name' => 'Henry Garcia',
                'email' => 'henry.garcia@student.com',
                'password' => Hash::make('password'),
                'role' => 'STUDENT',
                'wallet' => 550.00,
                'age' => 27,
            ],
        ];

        foreach ($students as $student) {
            User::create($student);
        }
    }
}
