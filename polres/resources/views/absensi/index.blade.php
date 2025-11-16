@extends('template_absen')

@section('title', 'Absensi')

@section('content')
    <div class="container">
        <h3 class="mb-4">Absensi Hari Ini</h3>

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Jika belum absen, tampilkan form Check In --}}
        @if (!$todayAbsensi)
            <form action="{{ route('pegawai.absensi.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="status" class="form-label">Pilih Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                        <option value="Alpha">Alpha</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Opsional">
                </div>
                <!-- Koordinat Lokasi -->
                <div class="form-group mb-3">
                    <label>Lokasi Anda</label>
                    <input type="text" id="latitude" name="latitude" class="form-control mb-2" readonly>
                    <input type="text" id="longitude" name="longitude" class="form-control" readonly>
                </div>
                {{-- GPS --}}
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <button type="submit" class="btn btn-success">Check In</button>
            </form>
        @elseif ($todayAbsensi && !$todayAbsensi->jam_pulang)
            {{-- Jika sudah Check In tapi belum Check Out --}}
            <form action="{{ route('pegawai.absensi.store') }}" method="POST">
                @csrf
                {{-- Hidden input status tetap dikirim agar validasi controller aman --}}
                <input type="hidden" name="status" value="{{ $todayAbsensi->status }}">
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <input type="hidden" name="keterangan" value="{{ $todayAbsensi->keterangan }}">

                <button type="submit" class="btn btn-danger">Check Out</button>
            </form>
        @endif

        {{-- Jika sudah absen, tampilkan detail --}}
        @if ($todayAbsensi)
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="mb-3">Absensi Terekam</h5>
                    <p><strong>Terekam pada:</strong> {{ $todayAbsensi->lokasi ?? '-' }}</p>
                    <p><strong>Hari ini:</strong>
                        {{ \Carbon\Carbon::parse($todayAbsensi->tanggal)->translatedFormat('l, d F Y') }}</p>
                    <p><strong>Nama:</strong> {{ $todayAbsensi->user->pegawai->nama ?? '-' }}</p>
                    <p><strong>Status:</strong> {{ $todayAbsensi->status }}</p>
                    <p><strong>Jam Masuk:</strong> {{ $todayAbsensi->jam_masuk }}</p>
                    <p><strong>Jam Pulang:</strong> {{ $todayAbsensi->jam_pulang ?? '-' }}</p>
                    <p><strong>Keterangan:</strong> {{ $todayAbsensi->keterangan ?? '-' }}</p>
                    <p><strong>Koordinat GPS:</strong>
                        {{ $todayAbsensi->latitude ?? '-' }}, {{ $todayAbsensi->longitude ?? '-' }}
                    </p>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Ambil lokasi GPS (berlaku untuk Check In & Check Out)
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            });
        }
    </script>
    <script>
document.querySelector("form").addEventListener("submit", function(e) {
    const kantorLat = -6.3438848;
    const kantorLng = 106.7286528;

    const lat = parseFloat(document.getElementById("latitude").value);
    const lng = parseFloat(document.getElementById("longitude").value);

    // hitung jarak
    function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
        var R = 6371;
        var dLat = (lat2-lat1) * Math.PI / 180;
        var dLon = (lon2-lon1) * Math.PI / 180;
        var a =
            Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon/2) * Math.sin(dLon/2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    let distance = getDistanceFromLatLonInKm(lat, lng, kantorLat, kantorLng);

    if(distance > 0.1){ // lebih dari 100 meter
        e.preventDefault();
        alert("Lokasi tidak sesuai! Silakan ke kantor untuk absen.");
    }
});
</script>

@endsection
