<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'video_path',
        'thumbnail_path',
    ];

    public function accessRequests()
    {
        return $this->hasMany(AccessRequest::class);
    }

    public function videoAccesses()
    {
        return $this->hasMany(VideoAccess::class);
    }

    /**
     * Get active video accesses
     */
    public function activeAccesses()
    {
        return $this->hasMany(VideoAccess::class)->where('valid_until', '>', now());
    }

    /**
     * Get pending access requests
     */
    public function pendingRequests()
    {
        return $this->hasMany(AccessRequest::class)->where('status', 'pending');
    }

    /**
     * Get total users who have accessed this video
     */
    public function getTotalUsersAccessedAttribute()
    {
        return $this->videoAccesses()->distinct('user_id')->count();
    }
}
