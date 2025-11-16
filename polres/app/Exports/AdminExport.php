<?php

namespace App\Exports;

use App\Models\Admin;
use Maatwebsite\Excel\Concerns\FromCollection;

class AdminExport implements FromCollection
{
    public function collection()
    {
        return Admin::all();
    }
}
