<x-app-layout>
    <x-slot name="header">
        Video Management
    </x-slot>

    <!-- Success Message -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 notification-slide-in">
            <div class="bg-emerald-500/90 backdrop-blur-lg text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 max-w-md border border-emerald-400/30">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Header Section -->
    <div class="mb-6 flex justify-between items-center">
        <div class="flex flex-wrap gap-3">
            <div class="badge badge-info">
                {{ $videos->total() }} Total Videos
            </div>
            @php
                $activeAccess = \App\Models\VideoAccess::where('valid_until', '>', now())->count();
                $pendingRequests = \App\Models\AccessRequest::where('status', 'pending')->count();
                $thisMonth = \App\Models\Video::whereMonth('created_at', now()->month)
                                             ->whereYear('created_at', now()->year)
                                             ->count();
            @endphp
            <div class="badge badge-success">
                {{ $activeAccess }} Active Access
            </div>
            <div class="badge badge-warning">
                {{ $pendingRequests }} Pending Requests
            </div>
            <div class="badge badge-info">
                +{{ $thisMonth }} This Month
            </div>
        </div>
        <a href="{{ route('admin.videos.create') }}" class="btn-primary flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Video
        </a>
    </div>

    <!-- Video Grid - Customer Style -->
    <div class="video-grid animate-fade-in-up animate-delay-300">
                @forelse($videos as $video)
                    <div class="card group hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <!-- Thumbnail Container -->
                        <div class="relative aspect-video overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 rounded-t-2xl">
                            @if($video->thumbnail_path)
                                <img src="{{ asset('storage/' . $video->thumbnail_path) }}" 
                                     alt="{{ $video->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif



                            <!-- Duration Badge -->
                            <div class="absolute bottom-3 right-3">
                                <span class="px-3 py-1 bg-black/80 text-white text-sm font-semibold rounded-lg backdrop-blur-sm">
                                    @php
                                        // Try to get video file size as fallback for duration
                                        $videoPath = storage_path('app/public/' . $video->video_path);
                                        if (file_exists($videoPath)) {
                                            $fileSize = filesize($videoPath);
                                            $fileSizeMB = round($fileSize / 1024 / 1024, 1);
                                            echo $fileSizeMB . 'MB';
                                        } else {
                                            echo 'Video';
                                        }
                                    @endphp
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 space-y-4">
                            <!-- Title and Description -->
                            <div>
                                <h3 class="font-bold text-xl text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $video->title }}
                                </h3>
                                <p class="text-gray-600 text-sm line-clamp-2 leading-relaxed">
                                    {{ $video->description }}
                                </p>
                            </div>

                            <!-- Video Stats -->
                            <div class="p-4 bg-gray-50 border border-gray-200 rounded-xl">
                                <div class="flex items-center justify-between text-sm text-gray-600">
                                    @php
                                        $totalUsers = \App\Models\VideoAccess::where('video_id', $video->id)
                                                                            ->distinct('user_id')
                                                                            ->count('user_id');
                                    @endphp
                                    <span>{{ $totalUsers }} users accessed</span>
                                    <span>{{ $video->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex gap-2 pt-2">
                                <a href="{{ asset('storage/' . $video->video_path) }}" target="_blank" class="btn-primary flex-1 text-center flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                    Watch
                                </a>
                                <a href="{{ route('admin.videos.edit', $video) }}" class="btn-secondary flex-1 text-center">
                                    Edit
                                </a>
                                <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn-delete w-full"
                                            onclick="return confirm('Are you sure you want to delete this video?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center py-20 card rounded-3xl">
                            <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">No Videos Available</h3>
                            <p class="text-gray-600 mb-6">Get started by adding your first video</p>
                            <a href="{{ route('admin.videos.create') }}" class="btn-primary">
                                Add Video
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

    <!-- Pagination -->
    @if($videos->hasPages())
        <div class="mt-16 flex justify-center animate-fade-in-up animate-delay-300">
            <div class="card rounded-2xl p-4">
                {{ $videos->links() }}
            </div>
        </div>
    @endif
</x-app-layout>