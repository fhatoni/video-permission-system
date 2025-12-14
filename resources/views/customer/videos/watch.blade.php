<x-app-layout>
    <x-slot name="header">
        Now Watching
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Back Navigation -->
            <div class="mb-6 animate-fade-in-up">
                <a href="{{ route('customer.videos.index') }}"
                    class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors group">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="font-medium">Back to Library</span>
                </a>
            </div>

            <div class="max-w-5xl mx-auto space-y-6">
                    
                    <!-- Access Status Banner -->
                    <div class="card p-4 border-l-4 border-emerald-500 animate-fade-in-up animate-delay-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="p-2 bg-emerald-100 rounded-lg">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-emerald-700 font-semibold text-sm">Access Active</p>
                                    <p class="text-gray-600 text-xs">Expires {{ $access->valid_until->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                @if($access->valid_until > now())
                                    <p class="text-gray-900 font-semibold">{{ $access->valid_until->diffForHumans() }}</p>
                                @else
                                    <p class="text-red-600 font-semibold">Expired</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Video Player Container -->
                    <div class="video-player-container animate-fade-in-up animate-delay-300">
                        <video 
                            id="main-video"
                            controls 
                            class="w-full aspect-video bg-black" 
                            controlsList="nodownload" 
                            preload="metadata"
                            poster="{{ $video->thumbnail_path ? asset('storage/' . $video->thumbnail_path) : '' }}">
                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                            <p class="text-white p-8 text-center">
                                Your browser does not support the video tag. 
                                <a href="{{ asset('storage/' . $video->video_path) }}" class="text-blue-400 underline">Download the video</a>
                            </p>
                        </video>
                        
                        <!-- Custom Video Controls Overlay -->
                        <div class="video-controls">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <button id="play-pause" class="p-2 bg-white/20 hover:bg-white/30 rounded-full transition-colors">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </button>
                                    <div class="text-white text-sm font-medium">
                                        <span id="current-time">0:00</span> / <span id="duration">0:00</span>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <button class="p-2 bg-white/20 hover:bg-white/30 rounded-full transition-colors">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM13 18.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                                        </svg>
                                    </button>
                                    <button id="fullscreen" class="p-2 bg-white/20 hover:bg-white/30 rounded-full transition-colors">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Video Information -->
                    <div class="card rounded-2xl p-6 animate-fade-in-up animate-delay-300">
                        <div class="mb-4">
                            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $video->title }}</h1>
                            <div class="flex items-center space-x-4 text-sm text-gray-600">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $video->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        @if($video->description)
                            <div class="border-t border-gray-200 pt-4">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                                <p class="text-gray-700 leading-relaxed">{{ $video->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Player JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('main-video');
            const playPauseBtn = document.getElementById('play-pause');
            const fullscreenBtn = document.getElementById('fullscreen');
            const currentTimeSpan = document.getElementById('current-time');
            const durationSpan = document.getElementById('duration');

            // Format time helper
            function formatTime(seconds) {
                const minutes = Math.floor(seconds / 60);
                const remainingSeconds = Math.floor(seconds % 60);
                return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
            }

            // Update time display
            video.addEventListener('timeupdate', function() {
                currentTimeSpan.textContent = formatTime(video.currentTime);
            });

            video.addEventListener('loadedmetadata', function() {
                durationSpan.textContent = formatTime(video.duration);
            });

            // Play/Pause functionality
            playPauseBtn.addEventListener('click', function() {
                if (video.paused) {
                    video.play();
                    playPauseBtn.innerHTML = '<svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/></svg>';
                } else {
                    video.pause();
                    playPauseBtn.innerHTML = '<svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
                }
            });

            // Fullscreen functionality
            fullscreenBtn.addEventListener('click', function() {
                if (video.requestFullscreen) {
                    video.requestFullscreen();
                } else if (video.webkitRequestFullscreen) {
                    video.webkitRequestFullscreen();
                } else if (video.msRequestFullscreen) {
                    video.msRequestFullscreen();
                }
            });

            // Auto-hide controls
            let controlsTimeout;
            const videoContainer = document.querySelector('.video-player-container');
            
            videoContainer.addEventListener('mousemove', function() {
                clearTimeout(controlsTimeout);
                controlsTimeout = setTimeout(() => {
                    if (!video.paused) {
                        videoContainer.style.cursor = 'none';
                    }
                }, 3000);
            });

            video.addEventListener('play', function() {
                videoContainer.style.cursor = 'none';
            });

            video.addEventListener('pause', function() {
                videoContainer.style.cursor = 'default';
            });
        });
    </script>
</x-app-layout>