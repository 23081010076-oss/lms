@extends('frontend.master')

@section('content')


    @include('frontend.pages.course-details.breadcrumb')

    <!--======================================
        START COURSE DETAILS AREA
======================================-->
    <section class="course-details-area pb-20px">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pb-5">
                    <div class="course-details-content-wrap pt-90px">

                        @include('frontend.pages.course-details.learn-section')


                        @include('frontend.pages.course-details.course-content')

                        @include('frontend.pages.course-details.student-bought')

                        @include('frontend.pages.course-details.instructor-about')

                        @include('frontend.pages.course-details.student-feedback')


                        @include('frontend.pages.course-details.review')


                    </div><!-- end course-details-content-wrap -->
                </div><!-- end col-lg-8 -->

                @include('frontend.pages.course-details.right-sidebar')

            </div><!-- end row -->
        </div><!-- end container -->
    </section><!-- end course-details-area -->

    <!-- Modal -->
    @include('frontend.pages.course-details.course-preview-modal')

    @include('frontend.pages.course-details.related-course')


    @include('frontend.pages.course-details.become-teacher')




    <div class="section-block"></div>






@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Add to cart functionality
    $('.add-to-cart-btn').click(function() {
        const courseId = $(this).data('course-id');
        const button = $(this);
        
        // Disable button to prevent double click
        button.prop('disabled', true);
        button.html('<i class="la la-spinner la-spin mr-1"></i> Adding...');
        
        // Make AJAX request to add to cart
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
                    // Show success message
                    toastr.success(response.message || 'Course added to cart successfully!');
                    
                    // Update button
                    button.html('<i class="la la-check mr-1"></i> Added to Cart');
                    button.removeClass('theme-btn').addClass('btn-success');
                    
                    // Update cart count if exists
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }
                } else {
                    toastr.error(response.message || 'Failed to add course to cart');
                    button.prop('disabled', false);
                    button.html('<i class="la la-shopping-cart fs-18 mr-1"></i> Add to cart');
                }
            },
            error: function(xhr) {
                toastr.error('An error occurred. Please try again.');
                button.prop('disabled', false);
                button.html('<i class="la la-shopping-cart fs-18 mr-1"></i> Add to cart');
            }
        });
    });
});
</script>
@endpush

@push('scripts')




@endpush
