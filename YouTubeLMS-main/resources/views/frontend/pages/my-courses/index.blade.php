@extends('frontend.master')

@section('content')

<!--======================================
    START MY COURSES AREA
======================================-->
<section class="course-area pb-120px pt-100px">
    <div class="container">
        <div class="section-heading text-center">
            <h2 class="section__title">My Courses</h2>
            <span class="section-divider"></span>
            <p class="section__desc">Continue learning your purchased courses</p>
        </div><!-- end section-heading -->

        <div class="row">
            @if($purchasedCourses->count() > 0)
                @foreach($purchasedCourses as $order)
                    <div class="col-lg-4 responsive-column-half">
                        <div class="card card-item card-preview">
                            <div class="card-image">
                                <a href="{{ route('my-courses.show', $order->course->course_name_slug) }}" class="d-block">
                                    <img class="card-img-top lazy" width="240" height="240"
                                        src="{{ asset($order->course->course_image) }}"
                                        data-src="{{ asset($order->course->course_image) }}" 
                                        alt="{{ $order->course->course_name }}">
                                </a>
                                <div class="course-badge-labels">
                                    <div class="course-badge green">Purchased</div>
                                </div>
                            </div><!-- end card-image -->
                            <div class="card-body">
                                <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{ $order->course->category->name }}</h6>
                                
                                <h5 class="card-title">
                                    <a href="{{ route('my-courses.show', $order->course->course_name_slug) }}">
                                        {{ \Illuminate\Support\Str::limit($order->course->course_name, 50) }}
                                    </a>
                                </h5>
                                
                                <p class="card-text">
                                    <a href="#">{{ $order->course->user->name }}</a>
                                </p>
                                
                                <div class="rating-wrap d-flex align-items-center py-2">
                                    <div class="review-stars">
                                        <span class="rating-number">4.4</span>
                                        <span class="la la-star"></span>
                                        <span class="la la-star"></span>
                                        <span class="la la-star"></span>
                                        <span class="la la-star"></span>
                                        <span class="la la-star-o"></span>
                                    </div>
                                    <span class="rating-total pl-1">(20,230)</span>
                                </div><!-- end rating-wrap -->
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="course-meta">
                                        <p class="card-price text-black font-weight-bold">
                                            <i class="la la-clock mr-1"></i>
                                            {{ number_format($order->course->duration, 1) }} hours
                                        </p>
                                    </div>
                                    
                                    <a href="{{ route('my-courses.show', $order->course->course_name_slug) }}" 
                                       class="btn theme-btn btn-sm">
                                        Continue Learning <i class="la la-arrow-right icon ml-1"></i>
                                    </a>
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div><!-- end col-lg-4 -->
                @endforeach
            @else
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <img src="{{ asset('frontend/images/empty-courses.png') }}" alt="No courses" class="empty-state-img mb-4" style="max-width: 200px;">
                            <h3 class="empty-state-title">No courses purchased yet</h3>
                            <p class="empty-state-text">You haven't purchased any courses yet. Start learning by browsing our course catalog.</p>
                            <a href="{{ route('frontend.home') }}" class="btn theme-btn">
                                Browse Courses <i class="la la-arrow-right icon ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end course-area -->

@endsection
