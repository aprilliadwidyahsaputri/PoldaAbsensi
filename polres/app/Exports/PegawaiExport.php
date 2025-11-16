<?php

namespace App\Exports;

use App\Models\Pegawai;
use Maatwebsite\Excel\Concerns\FromCollection;

class PegawaiExport implements FromCollection
{
    public function collection()
    {
        return Pegawai::all(['id_pegawai', 'id_user', 'nama', 'alamat', 'jabatan', 'created_at']);
    }
}

