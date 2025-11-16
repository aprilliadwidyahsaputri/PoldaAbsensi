<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use Carbon\Carbon;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'nama_barang'   => 'Laptop Dell',
            'jumlah'        => 5,
            'tanggal_masuk' => Carbon::today(),
        ]);

        Barang::create([
            'nama_barang'   => 'Printer Canon',
            'jumlah'        => 2,
            'tanggal_masuk' => Carbon::today(),
        ]);
    }
}
