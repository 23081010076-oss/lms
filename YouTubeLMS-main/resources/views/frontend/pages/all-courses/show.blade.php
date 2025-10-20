@extends('frontend.master')

@section('content')

<!--======================================
    START COURSE DETAILS AREA
======================================-->
<section class="course-details-area pb-20px">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 pb-5">
                <div class="course-details-content-wrap pt-90px">
                    
                    <!-- Course Header -->
                    <div class="course-header mb-4">
                        <h1 class="course-title">{{ $course->course_name }}</h1>
                        <p class="course-subtitle text-muted">{{ $course->course_title }}</p>
                        <div class="course-meta d-flex align-items-center">
                            <span class="badge bg-primary me-2">{{ $course->category->name }}</span>
                            <span class="text-muted me-3">by {{ $course->user->name }}</span>
                            <span class="text-muted">
                                <i class="la la-clock mr-1"></i>
                                {{ number_format($course->duration, 1) }} hours
                            </span>
                        </div>
                    </div>

                    <!-- Course Image and Video -->
                    <div class="course-media mb-4">
                        <img src="{{ asset($course->course_image) }}" alt="{{ $course->course_name }}" 
                             class="img-fluid rounded mb-3" style="width: 100%; height: 400px; object-fit: cover;">
                        
                        @if($course->video_url || $course->video_file)
                            <div class="course-video-preview">
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#previewModal" 
                                   class="btn btn-primary btn-lg">
                                    <i class="la la-play mr-2"></i> Preview Course
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Course Description -->
                    <div class="course-description mb-4">
                        <h3>About This Course</h3>
                        <div class="description-content">
                            {!! nl2br(e($course->description)) !!}
                        </div>
                    </div>

                    <!-- Course Goals -->
                    @if($course->course_goal->count() > 0)
                        <div class="course-goals mb-4">
                            <h3>What You'll Learn</h3>
                            <ul class="list-unstyled">
                                @foreach($course->course_goal as $goal)
                                    <li class="mb-2">
                                        <i class="la la-check text-success mr-2"></i>
                                        {{ $goal->goal_name }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Course Requirements -->
                    @if($course->prerequisites)
                        <div class="course-requirements mb-4">
                            <h3>Requirements</h3>
                            <div class="requirements-content">
                                {!! nl2br(e($course->prerequisites)) !!}
                            </div>
                        </div>
                    @endif

                </div><!-- end course-details-content-wrap -->
            </div><!-- end col-lg-8 -->

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar sidebar-negative">
                    
                    <!-- Course Purchase Card -->
                    <div class="card card-item">
                        <div class="card-body">
                            <div class="course-pricing mb-3">
                                @if($course->discount_price > 0)
                                    <div class="price-display">
                                        <span class="current-price fs-24 font-weight-bold text-black">
                                            ${{ number_format($course->discount_price / 100, 2) }}
                                        </span>
                                        @if($course->discount_price < $course->selling_price)
                                            <span class="original-price text-muted mx-2">
                                                ${{ number_format($course->selling_price / 100, 2) }}
                                            </span>
                                            <span class="discount-badge badge bg-danger">
                                                {{ round((($course->selling_price - $course->discount_price) / $course->selling_price) * 100) }}% OFF
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <div class="price-display">
                                        <span class="current-price fs-24 font-weight-bold text-success">Free</span>
                                    </div>
                                @endif
                            </div>

                            @auth
                                @php
                                    $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
                                        ->where('course_id', $course->id)
                                        ->exists();
                                @endphp
                                
                                @if($hasPurchased)
                                    <div class="purchase-actions">
                                        <a href="{{ route('my-courses.show', $course->course_name_slug) }}" 
                                           class="btn btn-success btn-lg w-100 mb-2">
                                            <i class="la la-play mr-2"></i> Continue Learning
                                        </a>
                                    </div>
                                @else
                                    <div class="purchase-actions">
                                        <button type="button" class="btn btn-primary btn-lg w-100 mb-2 add-to-cart-btn" 
                                                data-course-id="{{ $course->id }}">
                                            <i class="la la-shopping-cart mr-2"></i> Add to Cart
                                        </button>
                                        <a href="{{ route('checkout.index') }}" class="btn btn-outline-primary btn-lg w-100">
                                            <i class="la la-shopping-bag mr-2"></i> Buy Now
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="purchase-actions">
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-2">
                                        <i class="la la-shopping-cart mr-2"></i> Add to Cart
                                    </a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg w-100">
                                        <i class="la la-shopping-bag mr-2"></i> Buy Now
                                    </a>
                                </div>
                            @endauth

                            <div class="course-features mt-4">
                                <h5>This course includes:</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="la la-play-circle text-primary mr-2"></i>
                                        {{ number_format($course->duration, 1) }} hours on-demand video
                                    </li>
                                    <li class="mb-2">
                                        <i class="la la-key text-primary mr-2"></i>
                                        Full lifetime access
                                    </li>
                                    <li class="mb-2">
                                        <i class="la la-mobile text-primary mr-2"></i>
                                        Access on mobile and TV
                                    </li>
                                    @if($course->certificate == 'yes')
                                        <li class="mb-2">
                                            <i class="la la-certificate text-primary mr-2"></i>
                                            Certificate of Completion
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Instructor Info -->
                    <div class="card card-item">
                        <div class="card-body">
                            <h5 class="card-title">Instructor</h5>
                            <div class="instructor-info">
                                <div class="instructor-avatar mb-3">
                                    <img src="{{ asset('frontend/images/avatar.png') }}" alt="Instructor" 
                                         class="rounded-circle" width="60" height="60">
                                </div>
                                <h6>{{ $course->user->name }}</h6>
                                <p class="text-muted small">Course Instructor</p>
                            </div>
                        </div>
                    </div>

                </div><!-- end sidebar -->
            </div><!-- end col-lg-4 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end course-details-area -->

<!-- Video Preview Modal -->
@if($course->video_url || $course->video_file)
    <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalTitle">{{ $course->course_name }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="video-container">
                        @if($course->video_file)
                            <video controls style="width: 100%; height: 400px;">
                                <source src="{{ $course->video_file }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @elseif($course->video_url)
                            <iframe id="videoPreview" style="width: 100%; height: 400px;" 
                                    frameborder="0" allowfullscreen></iframe>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Related Courses -->
@if($relatedCourses->count() > 0)
    <section class="related-courses-area pb-120px">
        <div class="container">
            <div class="section-heading text-center">
                <h3 class="section__title">Related Courses</h3>
                <span class="section-divider"></span>
            </div>
            
            <div class="row">
                @foreach($relatedCourses as $relatedCourse)
                    <div class="col-lg-3 col-md-6 responsive-column-half">
                        <div class="card card-item">
                            <div class="card-image">
                                <a href="{{ route('all-courses.show', $relatedCourse->course_name_slug) }}" class="d-block">
                                    <img class="card-img-top" src="{{ asset($relatedCourse->course_image) }}" 
                                         alt="{{ $relatedCourse->course_name }}">
                                </a>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">
                                    <a href="{{ route('all-courses.show', $relatedCourse->course_name_slug) }}">
                                        {{ \Illuminate\Support\Str::limit($relatedCourse->course_name, 40) }}
                                    </a>
                                </h6>
                                <p class="card-text small text-muted">by {{ $relatedCourse->user->name }}</p>
                                <p class="card-price">
                                    @if($relatedCourse->discount_price > 0)
                                        ${{ number_format($relatedCourse->discount_price / 100, 2) }}
                                    @else
                                        <span class="text-success">Free</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Add to cart functionality
    $('.add-to-cart-btn').click(function() {
        const courseId = $(this).data('course-id');
        const button = $(this);
        
        button.prop('disabled', true);
        button.html('<i class="la la-spinner la-spin mr-2"></i> Adding...');
        
        $.ajax({
            url: '{{ route("cart.add") }}',
            method: 'POST',
            data: {
                course_id: courseId,
                quantity: 1,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success('Course added to cart successfully!');
                    button.html('<i class="la la-check mr-2"></i> Added to Cart');
                    button.removeClass('btn-primary').addClass('btn-success');
                } else {
                    toastr.error('Failed to add course to cart');
                    button.prop('disabled', false);
                    button.html('<i class="la la-shopping-cart mr-2"></i> Add to Cart');
                }
            },
            error: function(xhr) {
                toastr.error('An error occurred. Please try again.');
                button.prop('disabled', false);
                button.html('<i class="la la-shopping-cart mr-2"></i> Add to Cart');
            }
        });
    });

    // Video preview functionality
    @if($course->video_url && !$course->video_file)
        $('#previewModal').on('show.bs.modal', function() {
            const videoUrl = '{{ $course->video_url }}';
            const videoId = extractYouTubeVideoID(videoUrl);
            if (videoId) {
                $('#videoPreview').attr('src', `https://www.youtube.com/embed/${videoId}`);
            }
        });
        
        $('#previewModal').on('hide.bs.modal', function() {
            $('#videoPreview').attr('src', '');
        });
        
        function extractYouTubeVideoID(url) {
            const regex = /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
            const match = url.match(regex);
            return match ? match[1] : null;
        }
    @endif
});
</script>
@endpush
