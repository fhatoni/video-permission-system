<x-app-layout>
    <x-slot name="header">
        Edit Video
    </x-slot>

    <div class="max-w-lg">
        <div class="card p-6 animate-fade-in">
            <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" 
                           id="title"
                           name="title" 
                           value="{{ old('title', $video->title) }}"
                           class="input-modern" 
                           placeholder="Enter video title"
                           required>
                    @error('title')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description"
                              name="description" 
                              rows="4"
                              class="input-modern resize-none" 
                              placeholder="Brief description about this video">{{ old('description', $video->description) }}</textarea>
                    @error('description')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="video" class="form-label">Replace Video (Optional)</label>
                    <input type="file" 
                           id="video"
                           name="video" 
                           accept="video/*"
                           class="input-modern file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gradient-to-r file:from-indigo-500 file:to-purple-600 file:text-white file:font-semibold hover:file:from-indigo-600 hover:file:to-purple-700 file:cursor-pointer">
                    <p class="text-gray-500 text-xs mt-2">Current: {{ basename($video->video_path) }}</p>
                    @error('video')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="thumbnail" class="form-label">Replace Thumbnail (Optional)</label>
                    <input type="file" 
                           id="thumbnail"
                           name="thumbnail" 
                           accept="image/*"
                           class="input-modern file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-100 file:text-gray-700 file:font-semibold hover:file:bg-gray-200 file:cursor-pointer">
                    @error('thumbnail')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary">
                        Update Video
                    </button>
                    <a href="{{ route('admin.videos.index') }}" class="btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>