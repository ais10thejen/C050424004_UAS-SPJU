<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMahasiswa
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user() instanceof \App\Models\Mahasiswa) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'Unauthorized. Only students (mahasiswa) are allowed.'
        ], 403);
    }
}
