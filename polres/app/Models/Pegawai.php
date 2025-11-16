<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pegawai
 *
 * @property int $id_pegawai
 * @property int $id_user
 * @property string $nama
 * @property string|null $jabatan
 * @property string|null $alamat
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User $user
 *
 * @package App\Models
 */
class Pegawai extends Model
{
	protected $table = 'pegawai';
	protected $primaryKey = 'id_pegawai';

	protected $casts = [
		'id_user' => 'int'
	];

	protected $fillable = [
		'id_user',
		'nama',
		'jabatan',
		'alamat',
        'ttl'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
