@extends('template_absen')

@section('title', 'Riwayat Absensi')

@section('content')
    <div class="container">
        <h3 class="mb-4">Laporan</h3>

        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#laporanModal">
            Buat Laporan
        </button>

        @if ($riwayat->isEmpty())
            <div class="alert alert-info">Belum ada data absensi.</div>
        @else
            <h5 class="mb-2">Riwayat Absensi</h5>
            @if (Auth::user()->role == 'admin')
            <a href="{{ route('laporan.export.absensi') }}" class="btn btn-danger mb-3">
                Export Absensi PDF
            </a>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            @if (Auth::user()->role == 'admin')
                                <th>Nama</th>
                            @endif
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
                                @if (Auth::user()->role == 'admin')
                                    <td>{{ optional($absen->user->pegawai)->nama ?? (optional($absen->user)->name ?? '-') }}
                                    </td>
                                @endif
                                <td>{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d F Y') }}</td>
                                <td>
                                    @if ($absen->status == 'Hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($absen->status == 'Sakit')
                                        <span class="badge bg-warning text-dark">Sakit</span>
                                    @elseif($absen->status == 'Izin')
                                        <span class="badge bg-info text-dark">Izin</span>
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
            </div>
        @endif


        @if ($laporan->isEmpty())
            <div class="alert alert-info">Belum ada Laporan.</div>
        @else
            <h5 class="mb-2">Laporan</h5>
            @if (Auth::user()->role == 'admin')
                <a href="{{ route('laporan.export.laporan') }}" class="btn btn-warning mb-3">
                    Export Laporan PDF
                </a>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            @if (Auth::user()->role == 'admin')
                                <th>Nama</th>
                            @endif
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>Isi</th>
                            <th>Status</th>
                            @if (Auth::user()->role == 'admin')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporan as $lapor)
                            <tr>
                                @if (Auth::user()->role == 'admin')
                                    <td>{{ optional($lapor->user->pegawai)->nama ?? (optional($lapor->user)->name ?? '-') }}
                                    </td>
                                @endif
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
                                @if (Auth::user()->role == 'admin')
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editLaporan{{ $lapor->id_laporan }}">
                                            Edit
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('laporan.destroy', $lapor->id_laporan) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus laporan ini?')"
                                                class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editLaporan{{ $lapor->id_laporan }}" tabindex="-1"
                                aria-labelledby="editLaporanLabel{{ $lapor->id_laporan }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('laporan.update', $lapor->id_laporan) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Laporan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="judul" class="form-label">Judul</label>
                                                    <input type="text" class="form-control" name="judul"
                                                        value="{{ $lapor->judul }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="isi" class="form-label">Isi</label>
                                                    <textarea class="form-control" name="isi" rows="4" required>{{ $lapor->isi }}</textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="new"
                                                            {{ $lapor->status == 'new' ? 'selected' : '' }}>New
                                                        </option>
                                                        <option value="confirmed"
                                                            {{ $lapor->status == 'confirmed' ? 'selected' : '' }}>
                                                            Confirmed</option>
                                                        <option value="onprogress"
                                                            {{ $lapor->status == 'onprogress' ? 'selected' : '' }}>On
                                                            Progress
                                                        </option>
                                                        <option value="done"
                                                            {{ $lapor->status == 'done' ? 'selected' : '' }}>Done
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal -->
    <div class="modal fade" id="laporanModal" tabindex="-1" aria-labelledby="laporanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('laporan.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="laporanModalLabel">Buat Laporan / Pengaduan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Laporan</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi Laporan</label>
                            <textarea class="form-control" id="isi" name="isi" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
