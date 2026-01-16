<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $course1 = Course::create([
            'title' => 'Introduction to Web Development',
            'description' => 'Learn the fundamentals of web development including HTML, CSS, and JavaScript. This comprehensive course will take you from beginner to confident web developer.',
            'instructor' => 'Dr. Sarah Johnson',
            'duration_hours' => 40,
            'is_published' => true,
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Getting Started with HTML',
            'content' => 'Learn the basics of HTML structure and elements.',
            'order' => 1,
            'duration_minutes' => 45,
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'Styling with CSS',
            'content' => 'Master CSS properties and selectors.',
            'order' => 2,
            'duration_minutes' => 60,
        ]);

        Lesson::create([
            'course_id' => $course1->id,
            'title' => 'JavaScript Fundamentals',
            'content' => 'Introduction to JavaScript programming concepts.',
            'order' => 3,
            'duration_minutes' => 90,
        ]);

        $course2 = Course::create([
            'title' => 'Data Science with Python',
            'description' => 'Explore the world of data science using Python. Learn data analysis, visualization, and machine learning basics with hands-on projects.',
            'instructor' => 'Prof. Michael Chen',
            'duration_hours' => 60,
            'is_published' => true,
        ]);

        Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Python Basics for Data Science',
            'content' => 'Introduction to Python programming for data analysis.',
            'order' => 1,
            'duration_minutes' => 50,
        ]);

        Lesson::create([
            'course_id' => $course2->id,
            'title' => 'Data Visualization with Matplotlib',
            'content' => 'Create stunning visualizations with Python.',
            'order' => 2,
            'duration_minutes' => 70,
        ]);

        $course3 = Course::create([
            'title' => 'Digital Marketing Mastery',
            'description' => 'Master the art of digital marketing. Learn SEO, social media marketing, content strategy, and analytics to grow your business online.',
            'instructor' => 'Emma Rodriguez',
            'duration_hours' => 30,
            'is_published' => true,
        ]);

        Lesson::create([
            'course_id' => $course3->id,
            'title' => 'SEO Fundamentals',
            'content' => 'Learn how to optimize websites for search engines.',
            'order' => 1,
            'duration_minutes' => 40,
        ]);

        Lesson::create([
            'course_id' => $course3->id,
            'title' => 'Social Media Strategy',
            'content' => 'Build effective social media campaigns.',
            'order' => 2,
            'duration_minutes' => 55,
        ]);

        Course::create([
            'title' => 'Mobile App Development',
            'description' => 'Build native mobile applications for iOS and Android. Learn modern development practices and create professional apps.',
            'instructor' => 'James Wilson',
            'duration_hours' => 50,
            'is_published' => true,
        ]);

        Course::create([
            'title' => 'Graphic Design Fundamentals',
            'description' => 'Learn the principles of graphic design, color theory, typography, and layout. Create stunning visual designs using industry-standard tools.',
            'instructor' => 'Lisa Anderson',
            'duration_hours' => 35,
            'is_published' => true,
        ]);

        Course::create([
            'title' => 'Business Analytics',
            'description' => 'Master business analytics to make data-driven decisions. Learn statistical analysis, forecasting, and business intelligence tools.',
            'instructor' => 'Dr. Robert Taylor',
            'duration_hours' => 45,
            'is_published' => true,
        ]);
    }
}
