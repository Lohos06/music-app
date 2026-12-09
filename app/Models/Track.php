<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Track extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'title',
        'artist',
        'music',
        'image',
        'display',
        'plays_count',
    ];

    public function playlists()
    {
        return $this->belongsToMany(Playlist::class);
    }

    public function getRouteKeyName() {
        return 'uuid';
    }
}
