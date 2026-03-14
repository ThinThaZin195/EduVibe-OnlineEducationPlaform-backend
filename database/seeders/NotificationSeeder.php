<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $notifications = [
            // General announcements
            [
                'title' => 'New Course Available: AI Ethics and Responsible ML',
                'content' => 'We\'re excited to announce our new course on AI Ethics and Responsible Machine Learning. Enroll now to learn about ethical considerations in AI development.',
                'target_audience' => 'ALL',
                'creator_email' => 'admin@eduvibe.com',
            ],
            [
                'title' => 'Platform Maintenance: Sunday 2-4 AM',
                'content' => 'Scheduled maintenance will occur this Sunday from 2-4 AM. The platform will be temporarily unavailable during this time.',
                'target_audience' => 'ALL',
                'creator_email' => 'admin@eduvibe.com',
            ],
            [
                'title' => 'Holiday Special: 20% Off All Courses',
                'content' => 'Celebrate the holidays with 20% off all our courses! Use code HOLIDAY20 at checkout. Valid through December 31st.',
                'target_audience' => 'STUDENTS',
                'creator_email' => 'admin@eduvibe.com',
            ],

            // Course-specific notifications
            [
                'title' => 'Web Development Course: Live Q&A Session',
                'content' => 'Join us for a live Q&A session on CSS Grid and Flexbox this Thursday at 7 PM EST. All enrolled students are welcome!',
                'target_audience' => 'STUDENTS',
                'creator_email' => 'sarah.johnson@eduvibe.com',
            ],
            [
                'title' => 'Python Course Update: New Advanced Topics',
                'content' => 'We\'ve added new content on decorators and metaclasses to the Advanced Python Programming course. Check it out!',
                'target_audience' => 'STUDENTS',
                'creator_email' => 'michael.chen@eduvibe.com',
            ],
            [
                'title' => 'Data Science: Guest Lecture Announcement',
                'content' => 'Exciting news! We\'ll have a guest lecture from a senior data scientist at Google next week. Don\'t miss it!',
                'target_audience' => 'STUDENTS',
                'creator_email' => 'emily.rodriguez@eduvibe.com',
            ],

            // Achievement notifications
            [
                'title' => 'Congratulations on Course Completion!',
                'content' => 'Congratulations to all students who completed courses this month! Keep up the great work in your learning journey.',
                'target_audience' => 'STUDENTS',
                'creator_email' => 'admin@eduvibe.com',
            ],
            [
                'title' => 'Top Performer: Alice Cooper',
                'content' => 'Shoutout to Alice Cooper for achieving the highest grade in the Web Development course! Excellent work!',
                'target_audience' => 'ALL',
                'creator_email' => 'sarah.johnson@eduvibe.com',
            ],

            // Teacher-specific notifications
            [
                'title' => 'New Assignment Submissions Available',
                'content' => 'You have new assignment submissions waiting for grading in your courses. Please review them within 7 days.',
                'target_audience' => 'TEACHERS',
                'creator_email' => 'admin@eduvibe.com',
            ],
            [
                'title' => 'Teaching Excellence Award Nominations',
                'content' => 'Nominations for the Teaching Excellence Award are now open. Nominate your favorite instructors!',
                'target_audience' => 'ALL',
                'creator_email' => 'admin@eduvibe.com',
            ],
        ];

        foreach ($notifications as $notificationData) {
            $creator = $users->where('email', $notificationData['creator_email'])->first();

            if ($creator) {
                Notification::create([
                    'title' => $notificationData['title'],
                    'content' => $notificationData['content'],
                    'target_audience' => $notificationData['target_audience'],
                    'creator_id' => $creator->id,
                ]);
            }
        }
    }
}
