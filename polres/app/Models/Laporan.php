<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Laporan
 * 
 * @property int $id_laporan
 * @property Carbon $tanggal
 * @property string $judul
 * @property string $isi
 * @property int $id_user
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 *
 * @package App\Models
 */
class Laporan extends Model
{
	protected $table = 'laporan';
	protected $primaryKey = 'id_laporan';

	protected $casts = [
		'tanggal' => 'datetime',
		'id_user' => 'int'
	];

	protected $fillable = [
		'tanggal',
		'judul',
		'isi',
		'id_user',
		'status'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'id_user');
	}
}
