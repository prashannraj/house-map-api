<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserStatusActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $user->loadMissing('status');
        if (! $user->status || ! $user->status->is_active || $user->status->code !== 'active') {
            return response()->json([
                'message' => 'This account is not eligible to access the API.',
            ], 403);
        }

        return $next($request);
    }
}
