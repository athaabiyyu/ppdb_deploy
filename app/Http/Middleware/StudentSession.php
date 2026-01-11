<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Middleware untuk melindungi student routes
 * Memastikan user dalam flow registration atau sudah login
 * 
 * Digunakan: Route::middleware(['student.session'])
 * 
 * Middleware ini hanya mengecek apakah user memiliki session yang valid
 * Pengecekan detail parameter ID dilakukan di StudentAccess
 */
class StudentSession
{
    public function handle(Request $request, Closure $next)
    {
        // Jangan ambil route ID di sini - biarkan StudentAccess yang handle
        // Middleware ini hanya cek: apakah ada session APAPUN?
        
        \Log::info('=== StudentSession Middleware (Gate 1) ===', [
            'path' => $request->path(),
            'ppdb_registration' => Session::has('ppdb_registration'),
            'student_login_id' => Session::get('student_login_id'),
            'ppdb_student_id' => Session::get('ppdb_student_id'),
        ]);
        
        // ✅ CEK 1: Apakah dalam flow registration?
        if (Session::has('ppdb_registration') && Session::has('ppdb_registration.session_id')) {
            \Log::info('✅ StudentSession: Pass - user dalam flow registration');
            return $next($request);
        }
        
        // ✅ CEK 2: Apakah sudah login?
        if (Session::has('student_login_id')) {
            \Log::info('✅ StudentSession: Pass - user sudah login');
            return $next($request);
        }
        
        // ✅ CEK 3: Apakah baru selesai registration?
        if (Session::has('ppdb_student_id')) {
            \Log::info('✅ StudentSession: Pass - user baru selesai registration');
            return $next($request);
        }
        
        // ❌ Tidak ada session sama sekali
        \Log::error('❌ StudentSession: Access Denied - tidak ada session', [
            'all_sessions' => array_keys(Session::all()),
        ]);
        
        return redirect()->route('home')
            ->with('error', 'Session Anda telah berakhir. Silakan mulai pendaftaran ulang atau login kembali.');
    }
}