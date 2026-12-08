<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedUser = (string) config('inabuket.admin.user');
        $expectedPassword = (string) config('inabuket.admin.password');

        if ($expectedPassword === '') {
            return response(
                'Halaman admin belum dikonfigurasi. Isi INA_BUKET_ADMIN_PASSWORD di file .env.',
                503
            );
        }

        $user = (string) $request->getUser();
        $password = (string) $request->getPassword();

        if (hash_equals($expectedUser, $user) && hash_equals($expectedPassword, $password)) {
            return $next($request);
        }

        return response('Akses ditolak.', 401, [
            'WWW-Authenticate' => 'Basic realm="INA BUKET Admin", charset="UTF-8"',
        ]);
    }
}
