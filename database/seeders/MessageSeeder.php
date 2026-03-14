<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $messages = [
            // Student to Teacher messages
            [
                'sender_email' => 'alice.cooper@student.com',
                'receiver_email' => 'sarah.johnson@eduvibe.com',
                'subject' => 'Question about CSS Layout',
                'content' => 'Hi Professor Johnson, I\'m having trouble understanding flexbox positioning. Could you provide some additional examples?',
                'read_at' => now(),
            ],
            [
                'sender_email' => 'bob.wilson@student.com',
                'receiver_email' => 'michael.chen@eduvibe.com',
                'subject' => 'Clarification on Exception Handling',
                'content' => 'Professor Chen, in the exception handling lesson, I\'m confused about when to use try-except vs try-finally. Can you explain?',
                'read_at' => null,
            ],
            [
                'sender_email' => 'carol.davis@student.com',
                'receiver_email' => 'emily.rodriguez@eduvibe.com',
                'subject' => 'Data Cleaning Assignment',
                'content' => 'Dr. Rodriguez, I\'ve submitted my data cleaning project. Could you review it when you have time?',
                'read_at' => now(),
            ],

            // Teacher to Student messages
            [
                'sender_email' => 'sarah.johnson@eduvibe.com',
                'receiver_email' => 'alice.cooper@student.com',
                'subject' => 'Re: Question about CSS Layout',
                'content' => 'Hi Alice, Great question! Flexbox can be tricky at first. I\'ve added some additional resources to the course materials. Let me know if you need more help.',
                'read_at' => now(),
            ],
            [
                'sender_email' => 'michael.chen@eduvibe.com',
                'receiver_email' => 'bob.wilson@student.com',
                'subject' => 'Re: Clarification on Exception Handling',
                'content' => 'Bob, try-except is for handling exceptions, while try-finally ensures cleanup code runs regardless of exceptions. I\'ll go over this in more detail in our next live session.',
                'read_at' => null,
            ],

            // Student to Student messages
            [
                'sender_email' => 'daniel.brown@student.com',
                'receiver_email' => 'emma.taylor@student.com',
                'subject' => 'Study Group for Data Science',
                'content' => 'Emma, want to form a study group for the Data Science Fundamentals course? We could meet virtually to discuss the assignments.',
                'read_at' => now(),
            ],
            [
                'sender_email' => 'emma.taylor@student.com',
                'receiver_email' => 'daniel.brown@student.com',
                'subject' => 'Re: Study Group for Data Science',
                'content' => 'That sounds great, Daniel! I\'m in. How about we start with the machine learning section? I\'m finding it challenging.',
                'read_at' => now(),
            ],

            // Teacher to Teacher messages
            [
                'sender_email' => 'david.thompson@eduvibe.com',
                'receiver_email' => 'sarah.johnson@eduvibe.com',
                'subject' => 'Collaborative Web Development Project',
                'content' => 'Sarah, I\'m working on a new React Native course. Would you be interested in collaborating on some cross-platform web/mobile content?',
                'read_at' => null,
            ],

            // Admin messages
            [
                'sender_email' => 'admin@eduvibe.com',
                'receiver_email' => 'alice.cooper@student.com',
                'subject' => 'Welcome to EduVibe!',
                'content' => 'Welcome Alice! Thank you for joining EduVibe. You now have access to all our courses. Start learning today!',
                'read_at' => now(),
            ],
            [
                'sender_email' => 'admin@eduvibe.com',
                'receiver_email' => 'bob.wilson@student.com',
                'subject' => 'Course Completion Certificate',
                'content' => 'Congratulations Bob! You\'ve completed the Advanced Python Programming course. Your certificate is now available in your dashboard.',
                'read_at' => now(),
            ],
        ];

        foreach ($messages as $messageData) {
            $sender = $users->where('email', $messageData['sender_email'])->first();
            $receiver = $users->where('email', $messageData['receiver_email'])->first();

            if ($sender && $receiver) {
                Message::create([
                    'sender_id' => $sender->id,
                    'receiver_id' => $receiver->id,
                    'subject' => $messageData['subject'],
                    'content' => $messageData['content'],
                    'read_at' => $messageData['read_at'],
                ]);
            }
        }
    }
}
