<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('inabuket_admin_authenticated') === true) {
            return $next($request);
        }

        return redirect()
            ->guest(route('admin.login'))
            ->with('admin_error', 'Silakan login terlebih dahulu untuk mengakses Back Office.');
    }
}
