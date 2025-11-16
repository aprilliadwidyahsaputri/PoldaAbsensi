<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // kalau kamu punya model User
use App\Models\Pegawai; // contoh kalau ada
use App\Models\Laporan; // contoh kalau ada
use App\Models\Absensi;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PegawaiExport;
use App\Imports\PegawaiImport;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function index()
    {
        // Ambil data dari database
        $totalUser = User::count();
        $totalPegawai = Pegawai::count();
        $totalLaporan = Laporan::count();
        $users = User::all();

        return view('admin', compact('totalUser', 'totalPegawai', 'totalLaporan', 'users'));
    }
    public function riwayatAbsensi()
    {
        $absensi = Absensi::with(['user.pegawai'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.absensi.riwayat', compact('absensiHariIni'));
    }
 public function seAbsensi()
    {
        // ambil absensi hari ini
        $absensiHariIni = Absensi::with(['user.pegawai'])
            ->whereDate('tanggal', Carbon::today())
            ->get();
        // ambil absensi sebelumnya (misal 7 hari terakhir kecuali hari ini)
        $absensiSebelumnya = Absensi::whereDate('tanggal', '<', Carbon::today())
        ->whereDate('tanggal', '>=', Carbon::today()->subDays(7))
        ->orderBy('tanggal', 'desc')
        ->get();


        return view('absensi.seabsensi', compact('absensiHariIni'));
    }
    // Import Excel
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new PegawaiImport, $request->file('file'));
        return back()->with('success', 'Data pegawai berhasil diimport!');
    }

    // Export Excel
    public function exportExcel()
    {
        return Excel::download(new PegawaiExport, 'pegawai.xlsx');
    }

    // Export PDF
    public function exportPdf()
    {
        $pegawai = Pegawai::all();
        $pdf = Pdf::loadView('pegawai.export_pdf', compact('pegawai'));
        return $pdf->download('pegawai.pdf');
    }
    // ✅ Tambahkan ini untuk menampilkan daftar pegawai
    public function pegawaiIndex()
    {
        $pegawai = Pegawai::all(); // ambil semua data pegawai
        return view('pegawai.index', compact('pegawai'));
    }

}
