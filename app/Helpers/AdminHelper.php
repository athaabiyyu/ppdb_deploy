<?php
namespace App\Helpers;
use App\Models\AdminUser;

class AdminHelper
{
    /**
     * Check apakah admin yang login adalah super admin
     */
    public static function isSuperAdmin(): bool
    {
        $adminId = session('admin_id');
        
        if (!$adminId) {
            return false;
        }
        
        $admin = AdminUser::find($adminId);
        
        return $admin && $admin->role === 'super_admin';
    }

    /**
     * Check apakah admin adalah admin biasa
     */
    public static function isRegularAdmin(): bool
    {
        $adminId = session('admin_id');
        
        if (!$adminId) {
            return false;
        }
        
        $admin = AdminUser::find($adminId);
        
        return $admin && $admin->role === 'admin';
    }

    public static function isAdmin(): bool
    {
        return self::isRegularAdmin() || self::isSuperAdmin();
    }

    /**
     * Get role admin yang login
     */
    public static function getAdminRole(): ?string
    {
        $adminId = session('admin_id');
        
        if (!$adminId) {
            return null;
        }
        
        $admin = AdminUser::find($adminId);
        
        return $admin ? $admin->role : null;
    }
}