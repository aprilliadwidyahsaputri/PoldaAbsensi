<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Barang
 * 
 * @property int $id_barang
 * @property string $nama_barang
 * @property int $jumlah
 * @property Carbon $tanggal_masuk
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Barang extends Model
{
	protected $table = 'barang';
	protected $primaryKey = 'id_barang';

	protected $casts = [
		'jumlah' => 'int',
		'tanggal_masuk' => 'datetime'
	];

	protected $fillable = [
		'nama_barang',
		'jumlah',
		'tanggal_masuk'
	];
}
