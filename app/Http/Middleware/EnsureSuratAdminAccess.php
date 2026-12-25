<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuratAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson() || $request->is('surat/api/*')) {
                return response()->json([
                    'detail' => 'Sesi login Anda telah berakhir. Silakan login kembali.',
                    'redirect' => url('/admin/login'),
                ], 401);
            }

            return redirect()->guest(url('/admin/login'));
        }

        if (!auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web'])) {
            if ($request->expectsJson() || $request->is('surat/api/*')) {
                return response()->json([
                    'detail' => 'Akses ditolak. Hanya Super Admin dan Admin Web yang dapat mengakses modul Surat.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Hanya Super Admin dan Admin Web yang dapat mengakses modul Generator SPT & SPPD.');
        }

        return $next($request);
    }
}
