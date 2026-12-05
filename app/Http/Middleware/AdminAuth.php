<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi halaman admin. Pengguna dianggap login bila di session
 * tersimpan `admin_id` yang masih cocok dengan data di tabel users.
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $id = $request->session()->get('admin_id');
        $user = $id ? User::find($id) : null;

        if (! $user) {
            $request->session()->forget('admin_id');

            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
        }

        view()->share('adminUser', $user);

        return $next($request);
    }
}
