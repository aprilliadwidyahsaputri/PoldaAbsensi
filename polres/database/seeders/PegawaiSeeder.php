<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        Pegawai::create([
            'nama'    => 'Budi Santoso',
            'jabatan' => 'Staff',
            'alamat'  => 'Malang',
        ]);

        Pegawai::create([
            'nama'    => 'Siti Aminah',
            'jabatan' => 'Kasir',
            'alamat'  => 'Surabaya',
        ]);
    }
}
