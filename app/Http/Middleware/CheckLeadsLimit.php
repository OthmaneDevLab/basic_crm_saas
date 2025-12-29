<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLeadsLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        $plan = $user->plan ?? 'free';

        $limit = match ($plan) {
            'free' => 10,
            'pro' => 100,
            'enterprise' => 1000,
            default => 10,
        };

        if ($user->leads()->count() >= $limit) {
            return response()->json([
                'message' => 'Leads limit reached. Upgrade your plan.'
            ], 403);
        }

        return $next($request);
    }
}
