<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Jika belum login sama sekali, barulah arahkan ke login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Jika user login tapi mencoba masuk ke rute yang BUKAN hak miliknya
        if (Auth::user()->role !== $role) {
            // Jika dia karyawan tapi genit mau masuk ke area admin, balikan ke halaman absennya
            if (Auth::user()->role === 'karyawan') {
                return redirect()->route('attendance.index')->withErrors([
                    'error' => 'Anda tidak memiliki hak akses ke halaman Admin.'
                ]);
            }
            // Jika dia admin tapi masuk ke rute karyawan, balikan ke dashboard admin
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
        }

        return $next($request);
    }
}
