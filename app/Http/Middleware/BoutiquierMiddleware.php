<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BoutiquierMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->role !== 'Boutiquier') {
            return response()->json([
                'status' => 403,
                'message' => 'Accès interdit'
            ], 403);
        }
        return $next($request);
    }
}
