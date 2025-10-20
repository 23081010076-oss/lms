<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class AllCoursesController extends Controller
{
    /**
     * Display all courses with filtering and pagination
     */
    public function index(Request $request)
    {
        $query = Course::with(['category', 'subcategory', 'user', 'course_goal'])
            ->where('status', 1); // Only show active courses

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by subcategory
        if ($request->filled('subcategory')) {
            $query->where('subcategory_id', $request->subcategory);
        }

        // Filter by price range
        if ($request->filled('price_range')) {
            switch ($request->price_range) {
                case 'free':
                    $query->where('discount_price', 0);
                    break;
                case 'under_50':
                    $query->where('discount_price', '<', 5000); // $50 in cents
                    break;
                case 'under_100':
                    $query->where('discount_price', '<', 10000); // $100 in cents
                    break;
                case 'over_100':
                    $query->where('discount_price', '>=', 10000); // $100 in cents
                    break;
            }
        }

        // Search by course name or description
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('course_name', 'like', "%{$searchTerm}%")
                  ->orWhere('course_title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        // Sort courses
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('discount_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('discount_price', 'desc');
                break;
            case 'name':
                $query->orderBy('course_name', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Paginate results
        $courses = $query->paginate(12);

        // Get categories and subcategories for filters
        $categories = Category::all();
        $subcategories = SubCategory::all();

        return view('frontend.pages.all-courses.index', compact('courses', 'categories', 'subcategories'));
    }

    /**
     * Display course details
     */
    public function show($slug)
    {
        $course = Course::where('course_name_slug', $slug)
            ->with(['category', 'subcategory', 'user', 'course_goal'])
            ->where('status', 1)
            ->firstOrFail();

        // Get related courses
        $relatedCourses = Course::where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->where('status', 1)
            ->with(['category', 'user'])
            ->limit(4)
            ->get();

        return view('frontend.pages.all-courses.show', compact('course', 'relatedCourses'));
    }
}
