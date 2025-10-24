<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Clear existing data
        \App\Models\Student::truncate();
        \App\Models\Course::truncate();
        \Illuminate\Support\Facades\DB::table('course_student')->truncate();

        // Re-enable foreign key checks
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Run the student and course seeder
        $this->call([
            StudentCourseSeeder::class,
        ]);
    }
}
