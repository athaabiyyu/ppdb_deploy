<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AdminUser;

class CheckAdminSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah admin sudah login (ada session admin_id)
        if (!session('admin_id')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek apakah admin masih ada di database
        $admin = AdminUser::find(session('admin_id'));
        
        if (!$admin) {
            session()->forget('admin_id');
            return redirect()->route('admin.login')->with('error', 'Sesi admin tidak valid');
        }

        // Admin sudah login, lanjutkan request
        return $next($request);
    }
}