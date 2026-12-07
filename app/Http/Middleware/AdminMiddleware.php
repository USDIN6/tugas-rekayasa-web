<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pelindung halaman administrator.
 * Autentikasi dilakukan manual dengan session, bukan package.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('admin_id');

        if (! $userId || ! \App\Models\User::find($userId)) {
            return redirect()
                ->route('login')
                ->with('gagal', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        // Pastikan data user tersedia untuk seluruh view admin.
        $request->session()->put('admin_user', \App\Models\User::find($userId));

        return $next($request);
    }
}
