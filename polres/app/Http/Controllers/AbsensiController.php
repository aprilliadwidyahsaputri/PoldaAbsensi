<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Laporan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // cari absensi hari ini
        $todayAbsensi = Absensi::where('id_pegawai', $user->id)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        return view('absensi.index', compact('todayAbsensi', 'user'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
    //         'latitude' => 'nullable|numeric',
    //         'longitude' => 'nullable|numeric',
    //         'keterangan' => 'nullable|string|max:255',
    //     ]);

    //     $user = auth()->user();
    //     $today = Carbon::today();

    //     $absensi = Absensi::where('id_pegawai', $user->id)
    //         ->whereDate('tanggal', $today)
    //         ->first();

    //     // default lokasi
    //     $lokasi = "Tidak diketahui";
    //     if ($request->latitude && $request->longitude) {
    //         try {
    //             $url = "https://nominatim.openstreetmap.org/reverse?lat={$request->latitude}&lon={$request->longitude}&format=json";
    //             $client = new \GuzzleHttp\Client();
    //             $res = $client->get($url, [
    //                 'headers' => [
    //                     'User-Agent' => 'AbsensiApp/1.0'
    //                 ]
    //             ]);
    //             $data = json_decode($res->getBody(), true);
    //             if (isset($data['display_name'])) {
    //                 $lokasi = $data['display_name'];
    //             }
    //         } catch (\Exception $e) {
    //             $lokasi = "Lokasi tidak dapat diambil";
    //         }
    //     }

    //     if (!$absensi) {
    //         // Check In
    //         Absensi::create([
    //             'id_pegawai' => $user->id,
    //             'tanggal'    => $today,
    //             'status'     => $request->status,
    //             'jam_masuk'  => Carbon::now()->format('H:i:s'),
    //             'latitude'   => $request->latitude,
    //             'longitude'  => $request->longitude,
    //             'lokasi'     => $lokasi,
    //             'keterangan' => $request->keterangan,
    //         ]);

    //         return redirect()->route('pegawai.absensi')->with('success', 'Check In berhasil!');
    //     } elseif ($absensi && !$absensi->jam_pulang) {
    //         // Check Out
    //         $absensi->update([
    //             'jam_pulang' => Carbon::now()->format('H:i:s'),
    //             'latitude'   => $request->latitude,
    //             'longitude'  => $request->longitude,
    //             'lokasi'     => $lokasi,
    //             'keterangan' => $request->keterangan,
    //         ]);

    //         return redirect()->route('pegawai.absensi')->with('success', 'Check Out berhasil!');
    //     } else {
    //         return redirect()->route('pegawai.absensi')->with('error', 'Anda sudah melakukan Check In dan Check Out hari ini.');
    //     }
    // }

    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Sakit,Izin,Alpha',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        $today = Carbon::today();

        $absensi = Absensi::where('id_pegawai', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        // // Lokasi kantor (Polresta Palangka Raya)
        // $officeLat = -2.2219;
        // $officeLng = 113.9166;
        // $maxDistance = 0.5; // dalam km, misal 500 meter toleransi
        // Lokasi kantor (Polresta Palangka Raya)
        $officeLat = -6.353180525625575;
        $officeLng = 106.73518857446656;
        $maxDistance = 0.5; // dalam km, misal 500 meter toleransi

        $lokasi = "Tidak diketahui";
        $isValidLocation = false;

        if ($request->latitude && $request->longitude) {
            $distance = $this->haversine(
                $request->latitude,
                $request->longitude,
                $officeLat,
                $officeLng
            );

            if ($distance <= $maxDistance) {
                $isValidLocation = true;
                $lokasi = "Polresta Palangka Raya";
            } else {
                return redirect()->route('pegawai.absensi')
                    ->with('error', 'Lokasi tidak sesuai, segera ke kantor untuk absen!');
            }
        }

        if (!$absensi) {
            // Check In
            Absensi::create([
                'id_pegawai' => $user->id,
                'tanggal'    => $today,
                'status'     => $request->status,
                'jam_masuk'  => Carbon::now()->format('H:i:s'),
                'latitude'   => $request->latitude,
                'longitude'  => $request->longitude,
                'lokasi'     => $lokasi,
                'keterangan' => $isValidLocation ? $request->keterangan : null,
            ]);

            return redirect()->route('pegawai.absensi')->with('success', 'Check In berhasil!');
        } elseif ($absensi && !$absensi->jam_pulang) {
            // Check Out
            $absensi->update([
                'jam_pulang' => Carbon::now()->format('H:i:s'),
                'latitude'   => $request->latitude,
                'longitude'  => $request->longitude,
                'lokasi'     => $lokasi,
                'keterangan' => $isValidLocation ? $request->keterangan : null,
            ]);

            return redirect()->route('pegawai.absensi')->with('success', 'Check Out berhasil!');
        } else {
            return redirect()->route('pegawai.absensi')->with('error', 'Anda sudah melakukan Check In dan Check Out hari ini.');
        }
    }

    public function riwayat()
    {
        $user = auth()->user();

        // Ambil semua absensi milik user, urutkan dari terbaru
        if (Auth::user()->role == 'admin') {
            $riwayat = Absensi::orderBy('tanggal', 'desc')
                ->get();
            $laporan = Laporan::orderBy('tanggal', 'desc')
                ->get();
        } else {
            $riwayat = Absensi::where('id_pegawai', $user->id)
                ->orderBy('tanggal', 'desc')
                ->get();
            $laporan = Laporan::where('id_user', $user->id)->orderBy('tanggal', 'desc')
                ->get();
        }



        return view('absensi.riwayat', compact('riwayat', 'laporan'));
    }
    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Radius bumi dalam km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c; // Jarak dalam km
    }
}
