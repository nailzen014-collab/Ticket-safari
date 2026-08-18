<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $umur = $request->query('umur');
        if(!$request->has('umur') || $umur < 18) {
            return response()->json(['message' => 'Anda harus berusia 18 tahun ke atas untuk mengakses halaman ini.'], 403);
        } 

        return $next($request);
    }
}
