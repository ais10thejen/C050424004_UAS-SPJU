<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDosen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user() instanceof \App\Models\Dosen) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'Unauthorized. Only lecturers (dosen) are allowed.'
        ], 403);
    }
}
