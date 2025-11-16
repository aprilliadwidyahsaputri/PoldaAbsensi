<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Absensi
 *
 * @property int $id
 * @property int $id_pegawai
 * @property Carbon $tanggal
 * @property string $status
 * @property Carbon|null $jam_masuk
 * @property Carbon|null $jam_pulang
 * @property string|null $lokasi
 * @property float|null $latitude
 * @property float|null $longitude
 * @property string|null $keterangan
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User $user
 *
 * @package App\Models
 */
class Absensi extends Model
{
	protected $table = 'absensi';

	protected $casts = [
		'id_pegawai' => 'int',
		'tanggal' => 'datetime',
		'jam_masuk' => 'datetime',
		'jam_pulang' => 'datetime',
		'latitude' => 'float',
		'longitude' => 'float'
	];

	protected $fillable = [
		'id_pegawai',
		'tanggal',
		'status',
		'jam_masuk',
		'jam_pulang',
		'lokasi',
		'latitude',
		'longitude',
        'lokasi',
		'keterangan'
	];
    

	public function user()
	{
		return $this->belongsTo(User::class, 'id_pegawai');
	}
}
