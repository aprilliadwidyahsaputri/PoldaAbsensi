<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
	protected $primaryKey = 'id';

    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    // Relasi ke pegawai (1 user = 1 pegawai)
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'id_pegawai');
    }
}
