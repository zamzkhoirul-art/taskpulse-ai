<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyimpan id pengguna aktif pada cookie yang dapat dibaca JavaScript.
 *
 * Data tugas, catatan kalender, dan riwayat chat disimpan di localStorage
 * per peramban; tanpa pemisahan per akun, pengguna baru akan melihat data
 * milik pengguna sebelumnya.
 */
class SetTaskPulseScope
{
    public const COOKIE = 'taskpulse_scope';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();

        if ($user !== null) {
            return $response->cookie(
                self::COOKIE,
                (string) $user->getKey(),
                60 * 24 * 365,
                '/',
                null,
                null,
                false,
            );
        }

        return $response->withoutCookie(self::COOKIE, '/');
    }
}
