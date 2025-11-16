<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Riwayat Absensi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        /* Tambahin styling badge seperti Bootstrap */
        .badge {
            display: inline-block;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }

        .bg-success {
            color: #fff;
            background-color: #198754;
        }

        .bg-danger {
            color: #fff;
            background-color: #dc3545;
        }

        .bg-warning {
            color: #000;
            background-color: #ffc107;
        }

        .bg-info {
            color: #000;
            background-color: #0dcaf0;
        }
    </style>
</head>

<body>
    <h3>Riwayat Absensi</h3>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Koordinat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $absen)
                <tr>
                    <td>{{ optional($absen->user->pegawai)->nama ?? (optional($absen->user)->name ?? '-') }}</td>
                    <td>{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>
                        @if ($absen->status == 'Hadir')
                            <span class="badge bg-success">Hadir</span>
                        @elseif($absen->status == 'Sakit')
                            <span class="badge bg-warning">Sakit</span>
                        @elseif($absen->status == 'Izin')
                            <span class="badge bg-info">Izin</span>
                        @else
                            <span class="badge bg-danger">Alpha</span>
                        @endif
                    </td>
                    <td>{{ $absen->jam_masuk ?? '-' }}</td>
                    <td>{{ $absen->jam_pulang ?? '-' }}</td>
                    <td>{{ $absen->lokasi ?? '-' }}</td>
                    <td>{{ $absen->keterangan ?? '-' }}</td>
                    <td>{{ $absen->latitude ?? '-' }}, {{ $absen->longitude ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
