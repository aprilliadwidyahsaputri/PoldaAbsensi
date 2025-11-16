@extends('template_side')

@section('title', 'Absensi')

@section('content')
    <div class="container">
        <div class="page-heading">
        <h3>Dashboard Admin</h3>
        <p class="text-muted">Selamat datang, hanya admin yang bisa mengakses halaman ini.</p>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12 col-lg-12">
                <div class="row">
                    <!-- Statistik User -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-people-fill" style="font-size: 3rem; color: blue;"></i>
                                <h5 class="mt-2">Total User</h5>
                                <h2>{{ $totalUser ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik Pegawai -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-person-badge-fill" style="font-size: 3rem; color: green;"></i>
                                <h5 class="mt-2">Total Pegawai</h5>
                                <h2>{{ $totalPegawai ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik Laporan -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-file-earmark-bar-graph" style="font-size: 3rem; color: orange;"></i>
                                <h5 class="mt-2">Total Laporan</h5>
                                <h2>{{ $totalLaporan ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

               <!-- Tabel Absensi Hari Ini -->
               
                <div class="row mt-4">
                     <div class="col-12">
                     <div class="card">
                     <div class="card-header">
                <h4>Absensi Hari Ini</h4>
                </div>
                <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(empty($users) || count($users) === 0)
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data user.</td>
                    </tr>
                    @endif
                    </tbody>
                    </table>
                    </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

