<?php

namespace App\Http\Middleware;

use App\Services\LocationScope;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LocationScopeMiddleware
{
    protected LocationScope $locationScope;

    public function __construct(LocationScope $locationScope)
    {
        $this->locationScope = $locationScope;
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        $scopeClosure = $this->locationScope->forUser($user);
        $scopeDescription = $this->locationScope->getScopeDescription($user);

        $request->merge([
            'locationScope' => $scopeClosure,
            'locationScopeDescription' => $scopeDescription,
        ]);

        $request->attributes->set('locationScope', $scopeClosure);
        $request->attributes->set('locationScopeDescription', $scopeDescription);

        return $next($request);
    }
}
