@extends('frontend.master')

@section('content')

<!--======================================
    START COURSE PLAYER AREA
======================================-->
<div class="course-player-wrapper">
    <div class="container-fluid">
        <div class="row">
            <!-- Video Player Section -->
            <div class="col-lg-8">
                <div class="video-player-container">
                    <div class="video-wrapper">
                        <iframe id="videoPlayer" 
                                class="video-iframe" 
                                width="100%" 
                                height="450"
                                frameborder="0" 
                                allowfullscreen>
                        </iframe>
                    </div>
                    
                    <!-- Video Title and Description -->
                    <div class="video-info p-4">
                        <h3 id="lectureTitle" class="video-title mb-2">Select a lecture to start learning</h3>
                        <p id="lectureDescription" class="video-description text-muted">
                            Choose a lecture from the course content sidebar to begin watching.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Course Content Sidebar -->
            <div class="col-lg-4">
                <div class="course-content-sidebar">
                    <div class="course-header p-3 bg-white border-bottom">
                        <h4 class="course-title mb-1">{{ $course->course_name }}</h4>
                        <p class="course-instructor text-muted mb-0">
                            by {{ $course->user->name }}
                        </p>
                    </div>
                    
                    <!-- Course Progress -->
                    <div class="course-progress p-3 bg-light">
                        <div class="progress mb-2">
                            <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="text-muted">0% Complete</small>
                    </div>
                    
                    <!-- Course Content -->
                    <div class="course-content">
                        <div class="content-header p-3 bg-white border-bottom">
                            <h5 class="mb-0">Course Content</h5>
                        </div>
                        
                        <div class="content-list">
                            @foreach($sections as $section)
                                <div class="section-item">
                                    <div class="section-header p-3 border-bottom" data-toggle="collapse" data-target="#section{{ $section->id }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">{{ $section->section_title }}</h6>
                                            <i class="la la-chevron-down"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="collapse" id="section{{ $section->id }}">
                                        <div class="lecture-list">
                                            @php
                                                $sectionLectures = $lectures->where('section_id', $section->id);
                                            @endphp
                                            
                                            @foreach($sectionLectures as $lecture)
                                                <div class="lecture-item p-3 border-bottom lecture-item-{{ $lecture->id }}" 
                                                     data-lecture-id="{{ $lecture->id }}"
                                                     data-video-url="{{ $lecture->video_url }}"
                                                     style="cursor: pointer;">
                                                    <div class="d-flex align-items-center">
                                                        <div class="lecture-icon mr-3">
                                                            <i class="la la-play-circle-o text-primary"></i>
                                                        </div>
                                                        <div class="lecture-info flex-grow-1">
                                                            <h6 class="lecture-title mb-1">{{ $lecture->lecture_name }}</h6>
                                                            <small class="text-muted">{{ gmdate('i:s', $lecture->video_duration) }}</small>
                                                        </div>
                                                        <div class="lecture-status">
                                                            <i class="la la-circle-o text-muted"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.course-player-wrapper {
    background-color: #f8f9fa;
    min-height: 100vh;
    padding-top: 20px;
}

.video-player-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.video-iframe {
    border-radius: 8px 8px 0 0;
}

.course-content-sidebar {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-height: 80vh;
    overflow-y: auto;
}

.lecture-item:hover {
    background-color: #f8f9fa;
}

.lecture-item.active {
    background-color: #e3f2fd;
    border-left: 4px solid #2196f3;
}

.lecture-item.completed .lecture-status i {
    color: #4caf50 !important;
}

.section-header:hover {
    background-color: #f8f9fa;
    cursor: pointer;
}

.content-list {
    max-height: 60vh;
    overflow-y: auto;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Function to extract YouTube video ID
    function extractYouTubeVideoID(url) {
        const regex = /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
        const match = url.match(regex);
        return match ? match[1] : null;
    }
    
    // Function to load video
    function loadVideo(videoUrl, lectureTitle, lectureDescription, videoFile = null) {
        // Check if it's a YouTube URL or uploaded video file
        if (videoFile) {
            // Display uploaded video file
            $('#videoPlayer').attr('src', videoFile);
            $('#lectureTitle').text(lectureTitle);
            $('#lectureDescription').text(lectureDescription || 'Watch this lecture to continue learning.');
        } else {
            // Display YouTube video
            const videoId = extractYouTubeVideoID(videoUrl);
            if (videoId) {
                const embedUrl = `https://www.youtube.com/embed/${videoId}`;
                $('#videoPlayer').attr('src', embedUrl);
                $('#lectureTitle').text(lectureTitle);
                $('#lectureDescription').text(lectureDescription || 'Watch this lecture to continue learning.');
            }
        }
    }
    
    // Handle lecture click
    $('.lecture-item').click(function() {
        const lectureId = $(this).data('lecture-id');
        const videoUrl = $(this).data('video-url');
        const lectureTitle = $(this).find('.lecture-title').text();
        
        // Remove active class from all lectures
        $('.lecture-item').removeClass('active');
        
        // Add active class to clicked lecture
        $(this).addClass('active');
        
        // Load video
        loadVideo(videoUrl, lectureTitle);
        
        // Mark as completed (you can save this to database)
        $(this).addClass('completed');
        $(this).find('.lecture-status i').removeClass('la-circle-o').addClass('la-check-circle').css('color', '#4caf50');
    });
    
    // Handle section collapse
    $('.section-header').click(function() {
        const icon = $(this).find('i');
        icon.toggleClass('la-chevron-down la-chevron-up');
    });
});
</script>
@endpush
