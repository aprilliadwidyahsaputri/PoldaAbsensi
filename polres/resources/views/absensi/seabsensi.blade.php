@extends('template_side')

@section('title', 'Absensi Hari Ini')

@section('content')
<div class="container">
    <h3>Daftar Absensi Hari Ini</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensiHariIni as $i => $absen)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ optional($absen->user->pegawai)->nama ?? '-' }}</td>
                    <td>{{ $absen->tanggal }}</td>
                    <td>{{ $absen->jam_masuk }}</td>
                    <td>{{ $absen->jam_pulang }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada absensi hari ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
