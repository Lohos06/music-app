<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Hash;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cleComplete = $request->header('x-api-key');
        if (!$cleComplete) { return response()->json(['error' => 'Clé API manquante'], 401);}
        if (!str_contains($cleComplete, '.')) { return response()->json(['error' => 'Clé API mal formée'], 401);}

        [$uuid, $cleEnClair] = explode('.', $cleComplete, 2);
        if ($uuid === '' || $cleEnClair === '') { return response()->json(['error' => 'Clé API mal formée'], 401);}

        $hashRequest = ApiKey::where('uuid', $uuid)->first();
        if ($hashRequest === null) { return response()->json(['error' => 'Cle API invalide'], 401); }
        $hashCle = $hashRequest->key;

        if (!Hash::check($cleEnClair, $hashCle)) { return response()->json(['error' => 'Cle API invalide'], 401); }

        $request->setUserResolver(fn () => $hashRequest->users);
        return $next($request);
    }
}
