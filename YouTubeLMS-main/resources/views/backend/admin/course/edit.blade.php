@extends('backend.admin.master')

@section('content')
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Course Management</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.course.index') }}">Courses</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Course</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Edit Course: {{ $course->course_name }}</h4>
                    <a href="{{ route('admin.course.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Back to Courses
                    </a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.course.update', $course->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Course Basic Info -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="course_name" class="form-label">Course Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="course_name" id="course_name"
                                    placeholder="Enter course name" value="{{ old('course_name', $course->course_name) }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="course_name_slug" class="form-label">Course Slug <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="course_name_slug" id="course_name_slug"
                                    placeholder="Enter course slug" value="{{ old('course_name_slug', $course->course_name_slug) }}" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="course_title" class="form-label">Course Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="course_title" id="course_title"
                                    placeholder="Enter course title" value="{{ old('course_title', $course->course_title) }}" required>
                            </div>
                        </div>

                        <!-- Category and Subcategory -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" name="category_id" id="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($all_categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="subcategory_id" class="form-label">Subcategory <span class="text-danger">*</span></label>
                                <select class="form-select" name="subcategory_id" id="subcategory_id" required>
                                    <option value="">Select Subcategory</option>
                                    @foreach($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}" {{ old('subcategory_id', $course->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Instructor -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="instructor_id" class="form-label">Instructor <span class="text-danger">*</span></label>
                                <select class="form-select" name="instructor_id" id="instructor_id" required>
                                    <option value="">Select Instructor</option>
                                    @foreach($instructors as $instructor)
                                        <option value="{{ $instructor->id }}" {{ old('instructor_id', $course->instructor_id) == $instructor->id ? 'selected' : '' }}>
                                            {{ $instructor->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Course Image -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="course_image" class="form-label">Course Image</label>
                                @if($course->course_image)
                                    <div class="mb-2">
                                        <img src="{{ asset($course->course_image) }}" alt="Current Image" class="img-fluid" style="max-width: 200px;">
                                        <p class="text-muted small">Current image</p>
                                    </div>
                                @endif
                                <input type="file" class="form-control" name="image" id="course_image" accept="image/*">
                                <div class="mt-2">
                                    <img id="imagePreview" class="img-fluid" style="max-width: 200px; display: none;" />
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description" id="description" rows="5" required>{{ old('description', $course->description) }}</textarea>
                            </div>
                        </div>

                        <!-- Video Options -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="video_url" class="form-label">YouTube Video URL</label>
                                @if($course->video_url)
                                    <div class="mb-2">
                                        <iframe src="{{ str_replace('watch?v=', 'embed/', $course->video_url) }}" style="width: 100%; height: 200px;" frameborder="0" allowfullscreen></iframe>
                                        <p class="text-muted small">Current YouTube video</p>
                                    </div>
                                @endif
                                <input type="url" class="form-control" name="video_url" id="video_url"
                                    placeholder="Enter YouTube video URL" value="{{ old('video_url', $course->video_url) }}">
                                <iframe id="videoPreview" style="margin-top: 15px; display: none; width: 100%; height: 300px;"
                                    frameborder="0" allowfullscreen></iframe>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="video_file" class="form-label">Upload Video File</label>
                                @if($course->video_file)
                                    <div class="mb-2">
                                        <video controls style="width: 100%; height: 200px;">
                                            <source src="{{ $course->video_file }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        <p class="text-muted small">Current video file</p>
                                    </div>
                                @endif
                                <input type="file" class="form-control" name="video_file" id="video_file" accept="video/*">
                                <small class="text-muted">Supported formats: MP4, AVI, MOV, WMV, FLV, WebM (Max: 100MB)</small>
                                <video id="videoFilePreview" style="margin-top: 15px; display: none; width: 100%; height: 300px;" controls></video>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="selling_price" class="form-label">Selling Price (in cents) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="selling_price" id="selling_price"
                                    placeholder="e.g., 9999 for $99.99" value="{{ old('selling_price', $course->selling_price) }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="discount_price" class="form-label">Discount Price (in cents)</label>
                                <input type="number" class="form-control" name="discount_price" id="discount_price"
                                    placeholder="e.g., 7999 for $79.99" value="{{ old('discount_price', $course->discount_price) }}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="duration" class="form-label">Duration (hours)</label>
                                <input type="number" step="0.1" class="form-control" name="duration" id="duration"
                                    placeholder="e.g., 10.5" value="{{ old('duration', $course->duration) }}">
                            </div>
                        </div>

                        <!-- Course Goals -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Course Goals</label>
                                <div id="courseGoals">
                                    @if($course->course_goal->count() > 0)
                                        @foreach($course->course_goal as $goal)
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" name="course_goals[]" value="{{ $goal->goal_name }}" placeholder="Enter course goal">
                                                <button type="button" class="btn btn-outline-danger removeGoal">Remove</button>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" name="course_goals[]" placeholder="Enter course goal">
                                            <button type="button" class="btn btn-outline-danger removeGoal">Remove</button>
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addGoal">Add Goal</button>
                            </div>
                        </div>

                        <!-- Course Features -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Course Label</label>
                                <select class="form-select" name="label" id="label">
                                    <option value="">Select Label</option>
                                    <option value="beginner" {{ old('label', $course->label) == 'beginner' ? 'selected' : '' }}>Beginner</option>
                                    <option value="intermediate" {{ old('label', $course->label) == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                                    <option value="advanced" {{ old('label', $course->label) == 'advanced' ? 'selected' : '' }}>Advanced</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="certificate" class="form-label">Certificate</label>
                                <select class="form-select" name="certificate" id="certificate">
                                    <option value="">Select Option</option>
                                    <option value="yes" {{ old('certificate', $course->certificate) == 'yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="no" {{ old('certificate', $course->certificate) == 'no' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>
                        </div>

                        <!-- Course Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Course Features</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bestseller" value="1" id="bestseller" {{ old('bestseller', $course->bestseller) == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bestseller">Bestseller</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="featured" value="1" id="featured" {{ old('featured', $course->featured) == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="featured">Featured</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="highestrated" value="1" id="highestrated" {{ old('highestrated', $course->highestrated) == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="highestrated">Highest Rated</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" name="status" id="status">
                                    <option value="1" {{ old('status', $course->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $course->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <!-- Prerequisites -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="prerequisites" class="form-label">Prerequisites</label>
                                <textarea class="form-control" name="prerequisites" id="prerequisites" rows="3">{{ old('prerequisites', $course->prerequisites) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Update Course
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-generate slug from course name
    $('#course_name').on('input', function() {
        const courseName = $(this).val();
        const slug = courseName.toLowerCase()
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        $('#course_name_slug').val(slug);
    });

    // Load subcategories when category changes
    $('#category_id').on('change', function() {
        const categoryId = $(this).val();
        const subcategorySelect = $('#subcategory_id');
        
        subcategorySelect.empty().append('<option value="">Select Subcategory</option>');
        
        if (categoryId) {
            $.ajax({
                url: '/admin/subcategories/' + categoryId,
                type: 'GET',
                success: function(data) {
                    $.each(data, function(index, subcategory) {
                        subcategorySelect.append('<option value="' + subcategory.id + '">' + subcategory.name + '</option>');
                    });
                }
            });
        }
    });

    // Add/Remove course goals
    $('#addGoal').click(function() {
        const goalHtml = `
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="course_goals[]" placeholder="Enter course goal">
                <button type="button" class="btn btn-outline-danger removeGoal">Remove</button>
            </div>
        `;
        $('#courseGoals').append(goalHtml);
    });

    $(document).on('click', '.removeGoal', function() {
        $(this).closest('.input-group').remove();
    });

    // Image preview
    $('#course_image').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });

    // YouTube video preview
    $('#video_url').on('input', function() {
        const videoUrl = this.value;
        const videoPreview = document.getElementById('videoPreview');

        if (videoUrl) {
            const videoId = extractYouTubeVideoID(videoUrl);
            if (videoId) {
                videoPreview.src = `https://www.youtube.com/embed/${videoId}`;
                videoPreview.style.display = 'block';
            } else {
                videoPreview.style.display = 'none';
                videoPreview.src = '';
            }
        } else {
            videoPreview.style.display = 'none';
            videoPreview.src = '';
        }
    });

    // Video file preview
    $('#video_file').on('change', function(e) {
        const file = e.target.files[0];
        const videoPreview = document.getElementById('videoFilePreview');
        
        if (file) {
            // Check file size (100MB = 104857600 bytes)
            if (file.size > 104857600) {
                alert('File size too large. Maximum size is 100MB.');
                this.value = '';
                return;
            }
            
            // Create object URL for preview
            const objectURL = URL.createObjectURL(file);
            videoPreview.src = objectURL;
            videoPreview.style.display = 'block';
            
            // Clean up object URL when video loads
            videoPreview.onloadeddata = function() {
                URL.revokeObjectURL(objectURL);
            };
        } else {
            videoPreview.style.display = 'none';
            videoPreview.src = '';
        }
    });

    // Function to extract YouTube video ID
    function extractYouTubeVideoID(url) {
        const regex = /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
        const match = url.match(regex);
        return match ? match[1] : null;
    }
});
</script>
@endpush
