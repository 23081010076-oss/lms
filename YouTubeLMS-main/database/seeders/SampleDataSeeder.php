<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample categories
        $categories = [
            ['name' => 'Web Development', 'slug' => 'web-development'],
            ['name' => 'Mobile Development', 'slug' => 'mobile-development'],
            ['name' => 'Data Science', 'slug' => 'data-science'],
            ['name' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
            ['name' => 'Digital Marketing', 'slug' => 'digital-marketing'],
            ['name' => 'Programming', 'slug' => 'programming'],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }

        // Create sample subcategories
        $subcategories = [
            ['name' => 'Laravel', 'slug' => 'laravel', 'category_id' => 1],
            ['name' => 'React', 'slug' => 'react', 'category_id' => 1],
            ['name' => 'Vue.js', 'slug' => 'vue-js', 'category_id' => 1],
            ['name' => 'Android', 'slug' => 'android', 'category_id' => 2],
            ['name' => 'iOS', 'slug' => 'ios', 'category_id' => 2],
            ['name' => 'Python', 'slug' => 'python', 'category_id' => 3],
            ['name' => 'Machine Learning', 'slug' => 'machine-learning', 'category_id' => 3],
        ];

        foreach ($subcategories as $subcategory) {
            \App\Models\SubCategory::create($subcategory);
        }

        // Create sample slider
        \App\Models\Slider::create([
            'title' => 'Welcome to YouTube LMS',
            'short_description' => 'Learn from the best instructors and advance your career',
            'video_url' => 'https://www.youtube.com/watch?v=example',
            'image' => 'frontend/images/slider/slider-1.jpg',
        ]);

        // Create sample info boxes
        $infoBoxes = [
            ['title' => 'Expert Instructors', 'description' => 'Learn from industry experts', 'icon' => 'las la-user-graduate'],
            ['title' => 'Lifetime Access', 'description' => 'Access courses forever', 'icon' => 'las la-infinity'],
            ['title' => 'Certificate', 'description' => 'Get certified upon completion', 'icon' => 'las la-certificate'],
        ];

        foreach ($infoBoxes as $infoBox) {
            \App\Models\InfoBox::create($infoBox);
        }
    }
}
