<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Lesson;

class CourseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $course = Course::create([
            'name' => 'Sample Course',
            'slug' => 'sample-course',
            'price' => 0,
            'description' => 'A sample course created by seeder',
            'image' => null,
            'status' => 'published',
        ]);

        Lesson::create([
            'course_id' => $course->id,
            'title' => 'Introduction',
            'content' => 'Welcome to the sample course.',
            'video_url' => null,
            'order' => 1,
        ]);

        Lesson::create([
            'course_id' => $course->id,
            'title' => 'Second lesson',
            'content' => 'This is the second lesson.',
            'video_url' => null,
            'order' => 2,
        ]);
    }
}
