@extends('frontend.master')

@section('content')

<!--======================================
    START ALL COURSES AREA
======================================-->
<section class="course-area pb-120px pt-100px">
    <div class="container">
        <div class="section-heading text-center">
            <h2 class="section__title">All Courses</h2>
            <span class="section-divider"></span>
            <p class="section__desc">Discover all our available courses</p>
        </div><!-- end section-heading -->

        <!-- Search and Filter Section -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <form method="GET" action="{{ route('all-courses.index') }}" class="search-form">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search courses..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="la la-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <form method="GET" action="{{ route('all-courses.index') }}" class="filter-form">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    <input type="hidden" name="subcategory" value="{{ request('subcategory') }}">
                    <input type="hidden" name="price_range" value="{{ request('price_range') }}">
                    
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('all-courses.index') }}" class="row g-3">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                            
                            <div class="col-md-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Subcategory</label>
                                <select name="subcategory" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Subcategories</option>
                                    @foreach($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}" 
                                                {{ request('subcategory') == $subcategory->id ? 'selected' : '' }}>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Price Range</label>
                                <select name="price_range" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Prices</option>
                                    <option value="free" {{ request('price_range') == 'free' ? 'selected' : '' }}>Free</option>
                                    <option value="under_50" {{ request('price_range') == 'under_50' ? 'selected' : '' }}>Under $50</option>
                                    <option value="under_100" {{ request('price_range') == 'under_100' ? 'selected' : '' }}>Under $100</option>
                                    <option value="over_100" {{ request('price_range') == 'over_100' ? 'selected' : '' }}>Over $100</option>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <a href="{{ route('all-courses.index') }}" class="btn btn-outline-secondary">
                                        Clear Filters
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Count -->
        <div class="row mb-3">
            <div class="col-12">
                <p class="text-muted">
                    Showing {{ $courses->count() }} of {{ $courses->total() }} courses
                    @if(request()->hasAny(['search', 'category', 'subcategory', 'price_range']))
                        <a href="{{ route('all-courses.index') }}" class="text-primary ms-2">Clear all filters</a>
                    @endif
                </p>
            </div>
        </div>

        <!-- Courses Grid -->
        <div class="row">
            @forelse($courses as $course)
                <div class="col-lg-4 col-md-6 responsive-column-half">
                    <div class="card card-item card-preview">
                        <div class="card-image">
                            <a href="{{ route('all-courses.show', $course->course_name_slug) }}" class="d-block">
                                <img class="card-img-top lazy" width="240" height="240"
                                    src="{{ asset($course->course_image) }}"
                                    data-src="{{ asset($course->course_image) }}" 
                                    alt="{{ $course->course_name }}">
                            </a>
                            <div class="course-badge-labels">
                                @if($course->bestseller == '1')
                                    <div class="course-badge">Bestseller</div>
                                @elseif($course->featured == '1')
                                    <div class="course-badge">Featured</div>
                                @endif
                                
                                @if($course->discount_price < $course->selling_price)
                                    <div class="course-badge blue">
                                        -{{ round((($course->selling_price - $course->discount_price) / $course->selling_price) * 100) }}%
                                    </div>
                                @endif
                            </div>
                        </div><!-- end card-image -->
                        
                        <div class="card-body">
                            <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{ $course->category->name }}</h6>
                            
                            <h5 class="card-title">
                                <a href="{{ route('all-courses.show', $course->course_name_slug) }}">
                                    {{ \Illuminate\Support\Str::limit($course->course_name, 50) }}
                                </a>
                            </h5>
                            
                            <p class="card-text">
                                <a href="#">{{ $course->user->name }}</a>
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
                                <p class="card-price text-black font-weight-bold">
                                    @if($course->discount_price > 0)
                                        ${{ number_format($course->discount_price / 100, 2) }}
                                        @if($course->discount_price < $course->selling_price)
                                            <span class="before-price font-weight-medium">
                                                ${{ number_format($course->selling_price / 100, 2) }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-success">Free</span>
                                    @endif
                                </p>
                                
                                <div class="course-meta">
                                    <span class="text-muted">
                                        <i class="la la-clock mr-1"></i>
                                        {{ number_format($course->duration, 1) }}h
                                    </span>
                                </div>
                            </div>
                        </div><!-- end card-body -->
                    </div><!-- end card -->
                </div><!-- end col-lg-4 -->
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="empty-state">
                            <i class="la la-search fs-48 text-muted mb-3"></i>
                            <h3 class="empty-state-title">No courses found</h3>
                            <p class="empty-state-text">Try adjusting your search or filter criteria.</p>
                            <a href="{{ route('all-courses.index') }}" class="btn theme-btn">
                                View All Courses
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div><!-- end row -->

        <!-- Pagination -->
        @if($courses->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="pagination-wrapper text-center">
                        {{ $courses->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div><!-- end container -->
</section><!-- end course-area -->

@endsection
