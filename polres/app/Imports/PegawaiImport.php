<?php

namespace App\Imports;

use App\Models\Pegawai;
use Maatwebsite\Excel\Concerns\ToModel;

class PegawaiImport implements ToModel
{
    public function model(array $row)
    {
        return new Pegawai([
            'id_user' => $row[0],
            'nama'    => $row[1],
            'alamat'  => $row[2],
            'jabatan' => $row[3],
        ]);
    }
}

