<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Track;
use Illuminate\Support\Facades\Auth;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::where('display', true)->orderby('created_at', 'desc')->get();
        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
            'isAdmin' => Auth::user()?->admin ?? false,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tracks/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'music' => 'required|file|mimes:mp3,wav,ogg|max:10240', // 10MB
            'image' => 'nullable|image|max:2048',
        ]);

        $uuid = 'trk-' . Str::uuid();
        $musicPath = $request->file('music')->storeAs('tracks/musics', $uuid . '.' . $request->file('music')->getClientOriginalExtension());
        $imagePath = $request->file('image') ? $request->file('image')->storeAs('tracks/images', $uuid . '.' . $request->file('image')->getClientOriginalExtension()) : null;
        
        Track::create([
            'uuid' => $uuid,
            'title' => $request->title,
            'artist' => $request->artist,
            'music' => $musicPath,
            'image' => $imagePath,
        ]);

        return redirect()->route('tracks.index')->with('success', 'Track added successfully!');
    }

    public function edit(Track $track)
    {
        return Inertia::render('Tracks/Edit', [
            'track' => $track,
        ]);
    }

    public function update(Request $request, Track $track)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'music' => 'nullable|file|mimes:mp3,wav,ogg|max:10240', // 10MB
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('music')) {
            $uuid = $track->uuid;
            $musicPath = $request->file('music')->storeAs('tracks/musics', $uuid . '.' . $request->file('music')->getClientOriginalExtension());
            $track->music = $musicPath;
        }

        if ($request->hasFile('image')) {
            $uuid = $track->uuid;
            $imagePath = $request->file('image')->storeAs('tracks/images', $uuid . '.' . $request->file('image')->getClientOriginalExtension());
            $track->image = $imagePath;
        }

        $track->title = $request->title;
        $track->artist = $request->artist;
        $track->save();

        return redirect()->route('tracks.index')->with('success', 'Track updated successfully!');
    }

    public function destroy(Track $track)
    {
        $track->delete();
        return redirect()->route('tracks.index')->with('success', 'Track deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $tracks = Track::where('title', 'like', '%' . $query . '%')
            ->orWhere('artist', 'like', '%' . $query . '%')
            ->get();

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
            'searchQuery' => $query,
        ]);
    }
}
