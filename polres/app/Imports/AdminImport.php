<?php

namespace App\Imports;

use App\Models\Admin;
use Maatwebsite\Excel\Concerns\ToModel;

class AdminImport implements ToModel
{
    public function model(array $row)
    {
        return new Admin([
            'nama' => $row[0],
            'email' => $row[1],
            'jabatan' => $row[2] ?? null,
            'alamat' => $row[3] ?? null,
        ]);
    }
}
