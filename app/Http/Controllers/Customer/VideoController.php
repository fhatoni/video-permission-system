<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\AccessRequest;
use App\Models\VideoAccess;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::query();
        $userId = auth()->id();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter functionality
        if ($request->filled('filter')) {
            $filter = $request->get('filter');
            
            if ($filter === 'available') {
                $query->whereHas('videoAccesses', function($q) use ($userId) {
                    $q->where('user_id', $userId)
                      ->where('valid_until', '>', now());
                });
            } elseif ($filter === 'pending') {
                $query->whereHas('accessRequests', function($q) use ($userId) {
                    $q->where('user_id', $userId)
                      ->where('status', 'pending');
                });
            } elseif ($filter === 'new') {
                $query->whereDoesntHave('accessRequests', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->whereDoesntHave('videoAccesses', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
            }
        }

        $videos = $query->latest()->paginate(12)->withQueryString();

        // Optimize: Get all access information in bulk queries instead of N+1
        $videoIds = $videos->pluck('id');
        
        $accessRequests = AccessRequest::where('user_id', $userId)
            ->whereIn('video_id', $videoIds)
            ->where('status', 'pending')
            ->get()
            ->keyBy('video_id');

        $currentAccesses = VideoAccess::where('user_id', $userId)
            ->whereIn('video_id', $videoIds)
            ->where('valid_until', '>', now())
            ->get()
            ->keyBy('video_id');

        // Attach access information to videos
        foreach ($videos as $video) {
            $video->access_request = $accessRequests->get($video->id);
            $video->current_access = $currentAccesses->get($video->id);
        }

        return view('customer.videos.index', compact('videos'));
    }

    public function requestAccess(Video $video)
    {
        $userId = auth()->id();

        // Check if already has pending request
        $existingRequest = AccessRequest::where('user_id', $userId)
            ->where('video_id', $video->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return redirect()->route('customer.videos.index')
                ->with('error', 'You already have a pending request for this video.');
        }

        AccessRequest::create([
            'user_id' => $userId,
            'video_id' => $video->id,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.videos.index')
            ->with('success', 'Access request submitted successfully.');
    }

    public function watch(Video $video)
    {
        $userId = auth()->id();

        $access = VideoAccess::where('user_id', $userId)
            ->where('video_id', $video->id)
            ->where('valid_until', '>', now())
            ->first();

        if (!$access) {
            return redirect()->route('customer.videos.index')
                ->with('error', 'You do not have active access to this video.');
        }

        return view('customer.videos.watch', compact('video', 'access'));
    }
}
