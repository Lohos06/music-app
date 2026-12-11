<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\ApiKey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiKeyController extends Controller
{
    
    public function index()
    {
        $apikeys = ApiKey::where('user_id', Auth::id())->get();
        return Inertia::render('ApiKeys/Index', [
            'apikeys' => $apikeys,
        ]);
    }

    public function create() {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $uuid = 'apk-' . Str::uuid();
        $key = Str::random(64);
        $hash = Hash::make($key);
        $fullKey = $uuid . '.' . $key;

        $apikey = ApiKey::create([
            'uuid' => $uuid,
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'key' => $hash
        ]);

        return redirect()->route('apikeys.index')
            ->with('newApiKey', $fullKey);
    }


    public function edit(ApiKey $apikey)
    {
        return Inertia::render('ApiKeys/Edit', [
            'apikey' => $apikey,
        ]);
    }

    public function update(Request $request, ApiKey $apikey)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $apikey->update([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('apikeys.index')
            ->with('success', 'Api Key updated successfully.');
    }

    public function destroy(ApiKey $apikey)
    {
        $apikey->delete();

        return redirect()
            ->route('apikeys.index')
            ->with('success', 'Api Key deleted successfully.');
    }
}
