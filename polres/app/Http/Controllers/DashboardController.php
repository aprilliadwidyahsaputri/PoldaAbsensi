<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Barang;
use App\Models\Laporan;
use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'pegawaiCount' => Pegawai::count(),
            'barangCount'  => Barang::count(),
            'laporanCount'  => Laporan::count(),
            'absensiToday' => Absensi::whereDate('tanggal', Carbon::today())->count(),
        ]);
    }
}
