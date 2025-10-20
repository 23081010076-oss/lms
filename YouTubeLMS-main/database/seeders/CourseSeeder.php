<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get instructor user
        $instructor = \App\Models\User::where('role', 'instructor')->first();
        
        // Create sample courses
        $courses = [
            [
                'course_title' => 'Laravel 11 Complete Course',
                'course_name' => 'Laravel 11 Complete Course',
                'course_name_slug' => 'laravel-11-complete-course',
                'description' => 'Learn Laravel 11 from scratch with this comprehensive course covering all the latest features. Master PHP framework development with real-world projects.',
                'video_url' => 'https://www.youtube.com/watch?v=ImtZ5yENzgE',
                'selling_price' => 9999,
                'discount_price' => 7999,
                'duration' => 10.5,
                'category_id' => 1,
                'subcategory_id' => 1,
                'instructor_id' => $instructor->id,
                'status' => 1,
                'course_image' => 'frontend/images/course/course-1.jpg',
                'label' => 'New',
                'bestseller' => '1',
                'featured' => '1',
            ],
            [
                'course_title' => 'React.js Masterclass',
                'course_name' => 'React.js Masterclass',
                'course_name_slug' => 'react-js-masterclass',
                'description' => 'Master React.js with hooks, context, and modern development practices. Build real-world applications and components.',
                'video_url' => 'https://www.youtube.com/watch?v=DLX62G4lc44',
                'selling_price' => 14999,
                'discount_price' => 11999,
                'duration' => 15.75,
                'category_id' => 1,
                'subcategory_id' => 2,
                'instructor_id' => $instructor->id,
                'status' => 1,
                'course_image' => 'frontend/images/course/course-2.jpg',
                'label' => 'Popular',
                'bestseller' => '1',
                'featured' => '1',
            ],
            [
                'course_title' => 'Python for Data Science',
                'course_name' => 'Python for Data Science',
                'course_name_slug' => 'python-for-data-science',
                'description' => 'Learn Python programming for data analysis, visualization, and machine learning. Perfect for beginners and professionals.',
                'video_url' => 'https://www.youtube.com/watch?v=rfscVS0vtbw',
                'selling_price' => 19999,
                'discount_price' => 15999,
                'duration' => 20.25,
                'category_id' => 3,
                'subcategory_id' => 6,
                'instructor_id' => $instructor->id,
                'status' => 1,
                'course_image' => 'frontend/images/course/course-3.jpg',
                'label' => 'Trending',
                'bestseller' => '1',
                'featured' => '1',
            ],
            [
                'course_title' => 'Android Development with Kotlin',
                'course_name' => 'Android Development with Kotlin',
                'course_name_slug' => 'android-development-with-kotlin',
                'description' => 'Build Android apps using Kotlin programming language. From basics to advanced concepts and app publishing.',
                'video_url' => 'https://www.youtube.com/watch?v=FIRm6qy1gMs',
                'selling_price' => 17999,
                'discount_price' => 13999,
                'duration' => 18.5,
                'category_id' => 2,
                'subcategory_id' => 4,
                'instructor_id' => $instructor->id,
                'status' => 1,
                'course_image' => 'frontend/images/course/course-4.jpg',
                'label' => 'Hot',
                'bestseller' => '1',
                'featured' => '1',
            ],
        ];

        foreach ($courses as $courseData) {
            $course = \App\Models\Course::create($courseData);
            
            // Create course goals
            $goals = [
                'Learn the fundamentals',
                'Build real-world projects',
                'Master best practices',
                'Get job-ready skills',
            ];
            
            foreach ($goals as $goal) {
                \App\Models\CourseGoal::create([
                    'course_id' => $course->id,
                    'goal_name' => $goal,
                ]);
            }
        }
    }
}