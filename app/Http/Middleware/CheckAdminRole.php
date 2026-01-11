<?php
// app/Http/Middleware/CheckAdminRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AdminUser;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Cek apakah admin sudah login
        if (!session('admin_id')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu');
        }

        $admin = AdminUser::find(session('admin_id'));

        if (!$admin) {
            session()->forget('admin_id');
            return redirect()->route('admin.login')->with('error', 'Admin tidak ditemukan');
        }

        // Jika tidak ada roles yang diterima, anggap semua role bisa akses
        if (empty($roles)) {
            return $next($request);
        }

        // Cek apakah admin punya salah satu dari roles yang diminta
        $hasRole = false;
        foreach ($roles as $role) {
            if ($admin->role === $role) {
                $hasRole = true;
                break;
            }
        }

        // Jika tidak punya role yang diizinkan, return 403
        if (!$hasRole) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini');
        }

        return $next($request);
    }
}