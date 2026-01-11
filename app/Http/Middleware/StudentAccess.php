<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Middleware untuk melindungi akses per-parameter ID
 * Memvalidasi bahwa ID di route cocok dengan session yang aktif
 * 
 * Digunakan: ->middleware('student.access:id')
 * 
 * Catatan: StudentSession middleware sudah berjalan lebih dulu (Gate 1)
 * Middleware ini adalah Gate 2 - pengecekan detail ID
 */
class StudentAccess
{
    public function handle(Request $request, Closure $next, $paramName = 'id')
    {
        $idFromRoute = $request->route($paramName);
        
        \Log::info("=== StudentAccess Middleware (Gate 2 - param: {$paramName}) ===", [
            'id_from_route' => $idFromRoute,
            'ppdb_registration.session_id' => Session::get('ppdb_registration.session_id'),
            'student_login_id' => Session::get('student_login_id'),
            'ppdb_student_id' => Session::get('ppdb_student_id'),
        ]);
        
        // ✅ CEK 1: UUID dari registration flow (string)
        $sessionId = Session::get('ppdb_registration.session_id');
        if ($sessionId && $idFromRoute === $sessionId) {
            \Log::info('✅ StudentAccess: Valid - session UUID match');
            return $next($request);
        }
        
        // ✅ CEK 2: Student ID dari login (int)
        $loginId = Session::get('student_login_id');
        if ($loginId && (int)$loginId === (int)$idFromRoute) {
            \Log::info('✅ StudentAccess: Valid - login ID match');
            return $next($request);
        }
        
        // ✅ CEK 3: Student ID dari registration (int)
        $ppdbStudentId = Session::get('ppdb_student_id');
        if ($ppdbStudentId && (int)$ppdbStudentId === (int)$idFromRoute) {
            \Log::info('✅ StudentAccess: Valid - ppdb student ID match');
            return $next($request);
        }
        
        // ❌ Akses ditolak - ID tidak cocok
        \Log::error('❌ StudentAccess: Access Denied - ID mismatch', [
            'param_name' => $paramName,
            'id_from_route' => $idFromRoute,
            'session_id' => $sessionId,
            'login_id' => $loginId,
            'ppdb_student_id' => $ppdbStudentId,
        ]);
        
        return redirect()->route('home')
            ->with('error', 'Akses ditolak. ID Anda tidak valid atau session telah berakhir.');
    }
}