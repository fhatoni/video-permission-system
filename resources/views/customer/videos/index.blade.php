<x-app-layout>
    <x-slot name="header">
        Discover Amazing Content
    </x-slot>

    <!-- Success/Error Messages -->
    @if(session('success') || session('error'))
        <div class="fixed top-20 right-4 z-50 notification-slide-in">
            @if(session('success'))
                <div class="bg-emerald-500/90 backdrop-blur-lg text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 max-w-md border border-emerald-400/30">
                    <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-500/90 backdrop-blur-lg text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center space-x-3 max-w-md border border-red-400/30">
                    <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="mb-6 flex justify-between items-center">
                <div class="flex flex-wrap gap-2">
                    <span class="badge badge-success text-xs">
                        {{ $videos->where('current_access', '!=', null)->count() }} Available
                    </span>
                    <span class="badge badge-warning text-xs">
                        {{ $videos->where('access_request', '!=', null)->where('current_access', null)->count() }} Pending
                    </span>
                    <span class="badge badge-info text-xs">
                        {{ $videos->count() }} Total Videos
                    </span>
                </div>
            </div>

            <!-- Search and Filter Section -->
            <form method="GET" action="{{ route('customer.videos.index') }}" class="mb-8 animate-fade-in-up animate-delay-200" id="search-form">
                <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Type and press Enter to search..." 
                                class="input-modern w-full pl-12 pr-12 py-3 rounded-2xl border-2 focus:ring-2 focus:ring-blue-500/50 transition-all duration-300">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <div id="search-spinner" class="w-4 h-4 border-2 border-blue-200 border-t-blue-600 rounded-full animate-spin hidden"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <select name="filter" class="input-modern rounded-xl border-2 focus:ring-2 focus:ring-blue-500/50 transition-all duration-300" id="filter-select">
                            <option value="">All Categories</option>
                            <option value="available" {{ request('filter') === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="pending" {{ request('filter') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="new" {{ request('filter') === 'new' ? 'selected' : '' }}>New</option>
                        </select>
                        
                        <button type="submit" class="p-3 bg-white/80 hover:bg-white rounded-xl border border-gray-200 hover:border-gray-300 transition-all duration-300 group">
                            <svg class="w-5 h-5 text-gray-600 group-hover:text-gray-800 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                        
                        @if(request('search') || request('filter'))
                            <a href="{{ route('customer.videos.index') }}" class="p-3 bg-gray-100 hover:bg-gray-200 rounded-xl border border-gray-200 hover:border-gray-300 transition-all duration-300 group">
                                <svg class="w-5 h-5 text-gray-600 group-hover:text-gray-800 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Video Grid - Netflix/YouTube Style -->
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

                            <!-- Play Button Overlay -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white/95 rounded-full flex items-center justify-center transform scale-75 group-hover:scale-100 transition-transform duration-300 shadow-lg">
                                    <svg class="w-8 h-8 text-gray-800 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="absolute top-3 right-3">
                                @if($video->current_access)
                                    <span class="badge-success flex items-center">
                                        <div class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></div>
                                        <span class="text-white font-semibold">Available</span>
                                    </span>
                                @elseif($video->access_request)
                                    <span class="badge-warning flex items-center">
                                        <div class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></div>
                                        <span class="text-white font-semibold">Pending</span>
                                    </span>
                                @else
                                    <span class="badge-info flex items-center">
                                        <div class="w-2 h-2 bg-white rounded-full mr-2"></div>
                                        <span class="text-white font-semibold">New</span>
                                    </span>
                                @endif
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

                            <!-- Access Information -->
                            @if($video->current_access)
                                @if($video->current_access->valid_until > now())
                                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span class="text-emerald-700 text-sm font-medium">Expires</span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-emerald-600 text-sm font-semibold">
                                                    {{ $video->current_access->valid_until->diffForHumans() }}
                                                </span>
                                                <p class="text-emerald-500 text-xs">
                                                    {{ $video->current_access->valid_until->format('M d, g:i A') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span class="text-red-700 text-sm font-medium">Access Expired</span>
                                            </div>
                                            <span class="text-red-600 text-sm font-semibold">
                                                {{ $video->current_access->valid_until->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <!-- Action Button -->
                            <div class="pt-2">
                                @if($video->current_access)
                                    <a href="{{ route('customer.videos.watch', $video) }}"
                                        class="btn-primary w-full py-3 text-center font-bold rounded-xl flex items-center justify-center group/btn">
                                        <svg class="w-5 h-5 mr-2 group-hover/btn:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        Watch Now
                                    </a>
                                @elseif($video->access_request)
                                    <button disabled class="w-full py-3 px-6 bg-amber-100 border border-amber-200 text-amber-700 font-semibold rounded-xl cursor-not-allowed flex items-center justify-center">
                                        <div class="w-4 h-4 border-2 border-amber-600/30 border-t-amber-600 rounded-full animate-spin mr-2"></div>
                                        Awaiting Approval
                                    </button>
                                @else
                                    <form action="{{ route('customer.videos.request', $video) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-primary w-full py-3 px-6 font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center group/btn">
                                            <svg class="w-5 h-5 mr-2 group-hover/btn:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/>
                                            </svg>
                                            Request Access
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                @endforelse
            </div>

            @if($videos->isEmpty())
                <div class="text-center py-16">
                    <div class="max-w-md mx-auto">
                        <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            @if(request('search') || request('filter'))
                                No videos found
                            @else
                                No Videos Available
                            @endif
                        </h3>
                        <p class="text-gray-600 mb-6">
                            @if(request('search') || request('filter'))
                                Try adjusting your search or filter criteria
                            @else
                                Check back later for new content or contact your administrator
                            @endif
                        </p>
                        @if(request('search') || request('filter'))
                            <a href="{{ route('customer.videos.index') }}" class="btn-secondary inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Clear Filters
                            </a>
                        @else
                            <button onclick="window.location.reload()" class="btn-secondary inline-flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Refresh
                            </button>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Video Grid Container End -->
            </div>

            <!-- Pagination -->
            @if($videos->hasPages())
                <div class="mt-16 flex justify-center animate-fade-in-up animate-delay-300">
                    <div class="card rounded-2xl p-4">
                        {{ $videos->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Loading Overlay for AJAX requests -->
    <div id="video-loading" class="fixed inset-0 bg-black/50 backdrop-blur-lg z-50 flex items-center justify-center hidden">
        <div class="text-center bg-white rounded-2xl p-8 shadow-2xl">
            <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mb-4 mx-auto"></div>
            <p class="text-gray-800 font-medium">Loading videos...</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="search"]');
            const searchForm = document.querySelector('form');
            const searchSpinner = document.getElementById('search-spinner');
            let searchTimeout;
            let lastSearchValue = searchInput.value;

            // Manual search only - no auto-submit to prevent session issues
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                
                // Show visual feedback but don't auto-submit
                if (this.value.length > 0 && this.value !== lastSearchValue) {
                    searchSpinner.classList.remove('hidden');
                    
                    // Hide spinner after a short delay if no manual submit
                    searchTimeout = setTimeout(function() {
                        searchSpinner.classList.add('hidden');
                    }, 1000);
                } else if (this.value.length === 0) {
                    searchSpinner.classList.add('hidden');
                }
            });

            // Search on Enter key only
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    clearTimeout(searchTimeout);
                    
                    // Only submit if value has changed or is different from current
                    if (this.value !== lastSearchValue) {
                        searchSpinner.classList.remove('hidden');
                        lastSearchValue = this.value;
                        
                        // Use window.location instead of form.submit() to avoid session issues
                        const url = new URL(window.location.href);
                        url.searchParams.set('search', this.value);
                        if (url.searchParams.get('filter')) {
                            // Keep existing filter
                        } else {
                            url.searchParams.delete('filter');
                        }
                        window.location.href = url.toString();
                    }
                }
            });

            // Manual submit via search button
            const searchButton = document.querySelector('button[type="submit"]');
            if (searchButton) {
                searchButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    clearTimeout(searchTimeout);
                    
                    if (searchInput.value !== lastSearchValue) {
                        searchSpinner.classList.remove('hidden');
                        lastSearchValue = searchInput.value;
                        
                        // Use window.location instead of form.submit()
                        const url = new URL(window.location.href);
                        url.searchParams.set('search', searchInput.value);
                        const filterSelect = document.querySelector('select[name="filter"]');
                        if (filterSelect && filterSelect.value) {
                            url.searchParams.set('filter', filterSelect.value);
                        } else {
                            url.searchParams.delete('filter');
                        }
                        window.location.href = url.toString();
                    }
                });
            }

            // Handle filter changes
            const filterSelect = document.getElementById('filter-select');
            if (filterSelect) {
                filterSelect.addEventListener('change', function() {
                    const url = new URL(window.location.href);
                    if (this.value) {
                        url.searchParams.set('filter', this.value);
                    } else {
                        url.searchParams.delete('filter');
                    }
                    // Keep existing search
                    if (searchInput.value) {
                        url.searchParams.set('search', searchInput.value);
                    }
                    window.location.href = url.toString();
                });
            }

            // Hide spinner when page loads
            searchSpinner.classList.add('hidden');

            // Auto-hide notifications after 5 seconds
            setTimeout(function() {
                const notifications = document.querySelectorAll('.notification-slide-in');
                notifications.forEach(function(notification) {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(function() {
                        notification.remove();
                    }, 300);
                });
            }, 5000);
        });
    </script>
</x-app-layout>