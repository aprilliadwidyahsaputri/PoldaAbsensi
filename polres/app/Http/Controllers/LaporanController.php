<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\TbPresensi;
use App\Models\Barang;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index() {}

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
        ]);

        Laporan::create([
            'id_user' => Auth::user()->id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi'   => 'required|string',
            'status' => 'required|string'
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update([
            'judul'  => $request->judul,
            'isi'    => $request->isi,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();

        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }

    // Export Absensi
    public function exportAbsensi()
    {

        $riwayat = Absensi::orderBy('tanggal', 'desc')->get();

        $pdf = Pdf::loadView('pdf.absensi', compact('riwayat'));
        return $pdf->download('riwayat_absensi.pdf');
    }

    // Export Laporan
    public function exportLaporan()
    {
        $laporan = Laporan::orderBy('tanggal', 'desc')->get();

        $pdf = Pdf::loadView('pdf.laporan', compact('laporan'));
        return $pdf->download('laporan_.pdf');
    }
}
