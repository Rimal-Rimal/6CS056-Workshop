<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a student
        $student = Student::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        // 2. Create two courses
        $course1 = Course::create([
            'title' => 'Laravel Basics',
        ]);

        $course2 = Course::create([
            'title' => 'Database Design',
        ]);

        // 3. Attach the courses to the student in the pivot table
        $student->courses()->attach([
            $course1->id,
            $course2->id,
        ]);
    }
}
