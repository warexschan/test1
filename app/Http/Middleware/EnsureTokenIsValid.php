<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenIsValid
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->input('token') !== 'eyJhbGciOiJSUzI1N'
        ) {
            return response()->json([
                'message' => 'Ошибка token',
                'errors'  => ''
            ], 403);
        }

        return $next($request);
    }
}
