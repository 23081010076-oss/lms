<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\User;
use App\Services\CourseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminCourseController extends Controller
{
    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_courses = Course::latest()->with('user', 'category')->get();
        return view('backend.admin.course.index', compact('all_courses'));
    }

     public function courseStatus(Request $request)
    {
        $course = Course::find($request->course_id);

        if ($course) {
            $course->status = $request->status;
            $course->save();

            return response()->json(['success' => true, 'message' => 'Course status updated successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Course not found!']);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $all_categories = Category::all();
        $instructors = User::where('role', 'instructor')->get();
        return view('backend.admin.course.create', compact('all_categories', 'instructors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {
        $validatedData = $request->validated();
        
        // Set instructor_id to admin if not provided
        if (!isset($validatedData['instructor_id'])) {
            $validatedData['instructor_id'] = Auth::user()->id;
        }

        $course = $this->courseService->createCourse($validatedData, $request->file('image'), $request->file('video_file'));

        // Manage Course Goal
        if (!empty($validatedData['course_goals'])) {
            $this->courseService->createCourseGoals($course->id, $validatedData['course_goals']);
        }

        return redirect()->route('admin.course.index')->with('success', 'Course created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::where('id', $id)->with('user', 'category', 'subCategory')->first();
        return view('backend.admin.course.view', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::with('course_goal')->findOrFail($id);
        $all_categories = Category::all();
        $instructors = User::where('role', 'instructor')->get();
        $subcategories = SubCategory::where('category_id', $course->category_id)->get();
        
        return view('backend.admin.course.edit', compact('course', 'all_categories', 'instructors', 'subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, string $id)
    {
        $course = Course::findOrFail($id);
        $validatedData = $request->validated();
        
        // Update course
        $updatedCourse = $this->courseService->updateCourse($validatedData, $request->file('image'), $request->file('video_file'), $id);

        // Update course goals
        if (!empty($validatedData['course_goals'])) {
            // Delete existing goals
            $course->course_goal()->delete();
            // Create new goals
            $this->courseService->createCourseGoals($course->id, $validatedData['course_goals']);
        }

        return redirect()->route('admin.course.index')->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        
        // Delete course image if exists
        if ($course->course_image && file_exists(public_path($course->course_image))) {
            unlink(public_path($course->course_image));
        }
        
        // Delete course video if exists
        if ($course->video_file && file_exists(public_path($course->video_file))) {
            unlink(public_path($course->video_file));
        }
        
        // Delete course goals
        $course->course_goal()->delete();
        
        // Delete course
        $course->delete();
        
        return redirect()->route('admin.course.index')->with('success', 'Course deleted successfully!');
    }
}
