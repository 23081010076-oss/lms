<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLecture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyCoursesController extends Controller
{
    /**
     * Display user's purchased courses
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all purchased courses for the user
        $purchasedCourses = Order::with(['course.category', 'course.user'])
            ->where('user_id', $user->id)
            ->get();
            
        return view('frontend.pages.my-courses.index', compact('purchasedCourses'));
    }

    /**
     * Display course player for purchased course
     */
    public function show($courseSlug)
    {
        $user = Auth::user();
        
        // Get the course
        $course = Course::where('course_name_slug', $courseSlug)
            ->with(['category', 'subcategory', 'user', 'course_goal'])
            ->firstOrFail();
            
        // Check if user has purchased this course
        $hasPurchased = Order::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();
            
        if (!$hasPurchased) {
            return redirect()->route('course-details', $courseSlug)
                ->with('error', 'You need to purchase this course first.');
        }
        
        // Get course sections and lectures
        $sections = CourseSection::where('course_id', $course->id)
            ->orderBy('section_title')
            ->get();
            
        $lectures = CourseLecture::where('course_id', $course->id)
            ->orderBy('lecture_order')
            ->get();
            
        return view('frontend.pages.my-courses.course-player', compact('course', 'sections', 'lectures'));
    }

    /**
     * Get lecture content via AJAX
     */
    public function getLecture($courseSlug, $lectureId)
    {
        $user = Auth::user();
        
        // Get the course
        $course = Course::where('course_name_slug', $courseSlug)->firstOrFail();
        
        // Check if user has purchased this course
        $hasPurchased = Order::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();
            
        if (!$hasPurchased) {
            return response()->json(['error' => 'Access denied'], 403);
        }
        
        // Get the lecture
        $lecture = CourseLecture::where('id', $lectureId)
            ->where('course_id', $course->id)
            ->firstOrFail();
            
        return response()->json([
            'lecture' => $lecture,
            'course' => $course
        ]);
    }
}
