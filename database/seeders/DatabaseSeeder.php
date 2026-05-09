<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
        ]);

        $sarah = User::factory()->create([
            'first_name' => 'Sarah',
            'last_name' => 'Jenkins',
            'email' => 'sarah.j@example.com',
        ]);

        $michael = User::factory()->create([
            'first_name' => 'Michael',
            'last_name' => 'Chen',
            'email' => 'm.chen@example.com',
        ]);

        $cs101 = Course::create([
            'code' => 'CS101',
            'name' => 'Intro to Computer Science',
            'schedule' => 'Mon/Wed 10:00 AM',
        ]);

        $math201 = Course::create([
            'code' => 'MATH201',
            'name' => 'Calculus II',
            'schedule' => 'Tue/Thu 2:00 PM',
        ]);

        $cs101->students()->attach([$sarah->id, $michael->id]);
        $math201->students()->attach([$sarah->id]);

        Grade::create([
            'user_id' => $sarah->id,
            'course_id' => $cs101->id,
            'assignment_name' => 'Midterm Exam',
            'score' => 95,
            'max_score' => 100,
        ]);

        Attendance::create([
            'date' => '2026-05-03',
            'user_id' => $michael->id,
            'course_id' => $cs101->id,
            'status' => 'absent',
        ]);

        Attendance::create([
            'date' => '2026-05-03',
            'user_id' => $sarah->id,
            'course_id' => $cs101->id,
            'status' => 'present',
        ]);
    }
}
