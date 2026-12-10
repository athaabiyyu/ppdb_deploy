<?php
// app/Models/AdminUser.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminUser extends Model
{
    use HasFactory;

    protected $fillable = ['username', 'password', 'role'];
    protected $hidden = ['password'];

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdminSekolah()
    {
        return $this->role === 'admin_sekolah';
    }

    public function hasAccess($feature)
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $adminSekolahAccess = [
            'view_dashboard',
            'view_data_siswa',
            'view_student_detail',
            'print_student',
            'search_student',
            'export_csv',
        ];

        return in_array($feature, $adminSekolahAccess);
    }
}