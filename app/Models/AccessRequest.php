<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function videoAccess()
    {
        return $this->hasOne(VideoAccess::class, 'user_id', 'user_id')
                    ->where('video_id', $this->video_id);
    }
}
