<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan</title>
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
    <h3>Laporan</h3>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $absen)
                <tr>
                    <td>{{ optional($lapor->user->pegawai)->nama ?? (optional($lapor->user)->name ?? '-') }}
                    </td>
                    <td>{{ \Carbon\Carbon::parse($lapor->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>{{ $lapor->judul ?? '-' }}</td>
                    <td>{{ $lapor->isi ?? '-' }}</td>
                    <td>
                        @if ($lapor->status == 'new')
                            <span class="badge bg-info text-dark">New</span>
                        @elseif($lapor->status == 'confirmed')
                            <span class="badge bg-warning text-dark">Confirmed</span>
                        @elseif($lapor->status == 'onprogress')
                            <span class="badge bg-warning text-dark">On Progress</span>
                        @elseif($lapor->status == 'done')
                            <span class="badge bg-success">Done</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
