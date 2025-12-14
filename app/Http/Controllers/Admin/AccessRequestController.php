<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use App\Models\VideoAccess;
use Illuminate\Http\Request;

class AccessRequestController extends Controller
{
    public function index()
    {
        $requests = AccessRequest::with(['user', 'video', 'videoAccess'])->latest()->paginate(15);
        return view('admin.access-requests.index', compact('requests'));
    }

    public function approve(Request $request, AccessRequest $accessRequest)
    {
        $validated = $request->validate([
            'duration_hours' => 'required|integer|min:1|max:720',
        ]);

        // Explicitly cast to integer to ensure proper type
        $durationHours = (int) $validated['duration_hours'];

        VideoAccess::create([
            'user_id' => $accessRequest->user_id,
            'video_id' => $accessRequest->video_id,
            'valid_until' => now()->addHours($durationHours),
        ]);

        $accessRequest->update(['status' => 'approved']);

        return redirect()->route('admin.access-requests.index')->with('success', 'Access request approved successfully.');
    }

    public function reject(AccessRequest $accessRequest)
    {
        $accessRequest->update(['status' => 'rejected']);
        return redirect()->route('admin.access-requests.index')->with('success', 'Access request rejected.');
    }

    public function extend(Request $request, AccessRequest $accessRequest)
    {
        $validated = $request->validate([
            'duration_hours' => 'required|integer|min:1|max:720',
        ]);

        $durationHours = (int) $validated['duration_hours'];

        // Find existing video access
        $videoAccess = VideoAccess::where('user_id', $accessRequest->user_id)
                                 ->where('video_id', $accessRequest->video_id)
                                 ->first();

        if ($videoAccess) {
            // Extend from current expiry time or now (whichever is later)
            $baseTime = $videoAccess->valid_until > now() ? $videoAccess->valid_until : now();
            $videoAccess->update([
                'valid_until' => $baseTime->addHours($durationHours)
            ]);
        }

        return redirect()->route('admin.access-requests.index')->with('success', 'Access extended successfully.');
    }

    public function revoke(AccessRequest $accessRequest)
    {
        // Remove video access
        VideoAccess::where('user_id', $accessRequest->user_id)
                  ->where('video_id', $accessRequest->video_id)
                  ->delete();

        // Update request status back to rejected
        $accessRequest->update(['status' => 'rejected']);

        return redirect()->route('admin.access-requests.index')->with('success', 'Access revoked successfully.');
    }
}
