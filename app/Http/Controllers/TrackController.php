<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Track;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::all();
        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }
}
