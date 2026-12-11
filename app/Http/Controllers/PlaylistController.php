<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Track;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Playlist;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::where('user_id', Auth::id())
            ->withCount('tracks')
            ->get();

        return Inertia::render('PlayLists/Index', [
            'playlists' => $playlists,
        ]);
    }

    public function show(string $uuid)
    {
        $playlist = Playlist::where('uuid', $uuid)
            ->with(['tracks', 'users'])
            ->firstOrFail();
        return Inertia::render('PlayLists/Show', [
            'playlist' => $playlist,
        ]);
    }

    public function create()
    {
        $tracks = Track::all();
        return Inertia::render('PlayLists/Create', [
            'tracks' => $tracks,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tracks' => 'array',
            'tracks.*' => 'exists:tracks,uuid',
        ]);

        $playlist = Playlist::create([
            'title' => $validated['title'],
            'user_id' => Auth::id(),
            'uuid' => 'ply-' . Str::uuid(),
        ]);

        $playlist->tracks()->attach($validated['tracks'] ?? []);

        return redirect()
            ->route('playlists.index')
            ->with('success', 'Playlist created successfully.');
    }

    public function edit(Playlist $playlist)
    {
        return Inertia::render('PlayLists/Edit', [
            'playlist' => $playlist,
            'tracks' => Track::all(),
            'selectedTracks' => $playlist->tracks->pluck('uuid'),
        ]);
    }

    public function update(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tracks' => 'array',
            'tracks.*' => 'exists:tracks,uuid',
        ]);

        $playlist->update([
            'title' => $validated['title'],
        ]);

        $playlist->tracks()->sync($validated['tracks'] ?? []);

        return redirect()
            ->route('playlists.index')
            ->with('success', 'Playlist updated successfully.');
    }

    public function destroy(Playlist $playlist)
    {
        $playlist->tracks()->detach();

        $playlist->delete();

        return redirect()
            ->route('playlists.index')
            ->with('success', 'Playlist deleted successfully.');
    }


    public function apiIndex(Request $request) {
        $user = $request->user();
        $playlists = Playlist::where('user_id', $user->id)->with('tracks')->get();
        return response()->json($playlists);
    }
}
