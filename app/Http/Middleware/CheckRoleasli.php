<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleasli
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */

        public function handle(Request $request, Closure $next): Response
    {
        $role = $request->query('role');
        if(!$request->has('role') || $role !== 'admin') {
            return response()->json(['message' => 'Anda harus menjadi admin untuk mengakses halaman ini.'], 403);
        }

        return $next($request);
    }
    }

