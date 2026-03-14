<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $courses = Course::all();

        $payments = [
            // Course purchases
            [
                'user_email' => 'alice.cooper@student.com',
                'course_title' => 'Introduction to Web Development',
                'amount' => 99.99,
                'method' => 'credit_card',
                'type' => 'course_purchase',
                'card_last_four' => '4242',
            ],
            [
                'user_email' => 'alice.cooper@student.com',
                'course_title' => 'Data Science Fundamentals',
                'amount' => 199.99,
                'method' => 'credit_card',
                'type' => 'course_purchase',
                'card_last_four' => '4242',
            ],
            [
                'user_email' => 'alice.cooper@student.com',
                'course_title' => 'Mobile App Development with React Native',
                'amount' => 129.99,
                'method' => 'paypal',
                'type' => 'course_purchase',
                'card_last_four' => null,
            ],

            // Bob Wilson's payments
            [
                'user_email' => 'bob.wilson@student.com',
                'course_title' => 'Advanced Python Programming',
                'amount' => 149.99,
                'method' => 'credit_card',
                'type' => 'course_purchase',
                'card_last_four' => '5555',
            ],
            [
                'user_email' => 'bob.wilson@student.com',
                'course_title' => 'Machine Learning with TensorFlow',
                'amount' => 249.99,
                'method' => 'credit_card',
                'type' => 'course_purchase',
                'card_last_four' => '5555',
            ],

            // Wallet top-ups
            [
                'user_email' => 'carol.davis@student.com',
                'course_title' => null,
                'amount' => 200.00,
                'method' => 'credit_card',
                'type' => 'wallet_topup',
                'card_last_four' => '8888',
            ],
            [
                'user_email' => 'daniel.brown@student.com',
                'course_title' => null,
                'amount' => 150.00,
                'method' => 'paypal',
                'type' => 'wallet_topup',
                'card_last_four' => null,
            ],
            [
                'user_email' => 'emma.taylor@student.com',
                'course_title' => null,
                'amount' => 300.00,
                'method' => 'bank_transfer',
                'type' => 'wallet_topup',
                'card_last_four' => null,
            ],

            // More course purchases using wallet
            [
                'user_email' => 'carol.davis@student.com',
                'course_title' => 'Introduction to Web Development',
                'amount' => 99.99,
                'method' => 'wallet',
                'type' => 'course_purchase',
                'card_last_four' => null,
            ],
            [
                'user_email' => 'carol.davis@student.com',
                'course_title' => 'Cybersecurity Essentials',
                'amount' => 179.99,
                'method' => 'wallet',
                'type' => 'course_purchase',
                'card_last_four' => null,
            ],
            [
                'user_email' => 'daniel.brown@student.com',
                'course_title' => 'Data Science Fundamentals',
                'amount' => 199.99,
                'method' => 'wallet',
                'type' => 'course_purchase',
                'card_last_four' => null,
            ],

            // Teacher earnings (course sales)
            [
                'user_email' => 'sarah.johnson@eduvibe.com',
                'course_title' => null,
                'amount' => 79.99,
                'method' => 'platform',
                'type' => 'course_sale',
                'card_last_four' => null,
            ],
            [
                'user_email' => 'michael.chen@eduvibe.com',
                'course_title' => null,
                'amount' => 119.99,
                'method' => 'platform',
                'type' => 'course_sale',
                'card_last_four' => null,
            ],
            [
                'user_email' => 'emily.rodriguez@eduvibe.com',
                'course_title' => null,
                'amount' => 159.99,
                'method' => 'platform',
                'type' => 'course_sale',
                'card_last_four' => null,
            ],
        ];

        foreach ($payments as $paymentData) {
            $user = $users->where('email', $paymentData['user_email'])->first();
            $course = $paymentData['course_title'] ? $courses->where('title', $paymentData['course_title'])->first() : null;

            if ($user) {
                Payment::create([
                    'user_id' => $user->id,
                    'course_id' => $course ? $course->id : null,
                    'amount' => $paymentData['amount'],
                    'method' => $paymentData['method'],
                    'type' => $paymentData['type'],
                    'card_last_four' => $paymentData['card_last_four'],
                ]);
            }
        }
    }
}
