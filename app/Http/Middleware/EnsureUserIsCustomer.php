<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isCustomer(), 403, 'Halaman ini hanya untuk pelanggan.');

        return $next($request);
    }
}
