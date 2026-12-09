<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'title',
    ];

    public function tracks()
    {
        return $this->belongsToMany(
            Track::class,
            'playlist_track',
            'playlist_id',
            'track_id',
            'id',
            'uuid'
        );
    }
    
    
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
