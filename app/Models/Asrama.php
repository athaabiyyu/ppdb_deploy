<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Asrama extends Model
{
    protected $fillable = ['name', 'whatsapp_number', 'google_drive_link'];
    protected $table = 'asramas';
}