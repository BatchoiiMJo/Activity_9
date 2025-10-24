<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');
        \App\Models\Student::truncate();
        \App\Models\Course::truncate();
        \Illuminate\Support\Facades\DB::table('course_student')->truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Create sample courses
        $courses = [
            [
                'course_code' => 'CS101',
                'course_description' => 'Introduction to Computer Science',
                'photo' => 'cs101.jpg'
            ],
            [
                'course_code' => 'MATH201',
                'course_description' => 'Advanced Mathematics',
                'photo' => 'math201.jpg'
            ],
            [
                'course_code' => 'PHYS101',
                'course_description' => 'Physics Fundamentals',
                'photo' => 'phys101.jpg'
            ],
            [
                'course_code' => 'ENG101',
                'course_description' => 'English Composition',
                'photo' => 'eng101.jpg'
            ],
            [
                'course_code' => 'HIST202',
                'course_description' => 'World History',
                'photo' => 'hist202.jpg'
            ],
            [
                'course_code' => 'CHEM101',
                'course_description' => 'General Chemistry',
                'photo' => 'chem101.jpg'
            ],
            [
                'course_code' => 'BIO101',
                'course_description' => 'Biology Fundamentals',
                'photo' => 'bio101.jpg'
            ],
            [
                'course_code' => 'ART101',
                'course_description' => 'Introduction to Art',
                'photo' => 'art101.jpg'
            ],
            [
                'course_code' => 'MUS101',
                'course_description' => 'Music Appreciation',
                'photo' => 'mus101.jpg'
            ],
            
        ];

        $createdCourses = [];
        foreach ($courses as $course) {
            $createdCourses[] = Course::create($course);
        }

        // Create sample students
        $students = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '1234567890',
                'address' => '123 Main St, Anytown, USA'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '2345678901',
                'address' => '456 Oak Ave, Somewhere, USA'
            ],
            [
                'name' => 'Robert Johnson',
                'email' => 'robert.j@example.com',
                'phone' => '3456789012',
                'address' => '789 Pine Rd, Nowhere, USA'
            ],
            [
                'name' => 'Emily Davis',
                'email' => 'emily.d@example.com',
                'phone' => '4567890123',
                'address' => '321 Elm St, Anywhere, USA'
            ],
            [
                'name' => 'Michael Brown',
                'email' => 'michael.b@example.com',
                'phone' => '5678901234',
                'address' => '654 Maple Dr, Everywhere, USA'
            ],
            [
                'name' => 'Sarah Wilson',
                'email' => 'sarah.w@example.com',
                'phone' => '6789012345',
                'address' => '987 Cedar St, Anytown, USA'
            ],
            [
                'name' => 'William Taylor',
                'email' => 'william.t@example.com',
                'phone' => '7890123456',
                'address' => '567 Birch St, Somewhere, USA'
            ],
            [
                'name' => 'Olivia Anderson',
                'email' => 'olivia.a@example.com',
                'phone' => '8901234567',
                'address' => '246 Oak St, Nowhere, USA'
            ],
            [
                'name' => 'James Martin',
                'email' => 'james.m@example.com',
                'phone' => '9012345678',
                'address' => '135 Pine St, Everywhere, USA'
            ],
        ];

        foreach ($students as $studentData) {
            $student = Student::create($studentData);
            
            // Assign random courses to each student (1-3 courses per student)
            $randomCourses = array_rand($createdCourses, rand(1, 3));
            if (!is_array($randomCourses)) {
                $randomCourses = [$randomCourses];
            }
            
            foreach ($randomCourses as $courseIndex) {
                $student->courses()->attach($createdCourses[$courseIndex]);
            }
        }
    }
}
