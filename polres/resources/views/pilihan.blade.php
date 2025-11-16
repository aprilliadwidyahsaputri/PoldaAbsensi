@extends('template')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Dashboard</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <!-- Menu Admin -->
                <div class="col-12 col-md-4">
                    <div class="card text-center p-4">
                        <h4>Admin</h4>
                        <p>Kelola data pegawai & user</p>
                        <a href="{{ url('admin') }}" class="btn btn-primary">Masuk</a>
                    </div>
                </div>

                <!-- Menu Absensi -->
                <div class="col-12 col-md-4">
                    <div class="card text-center p-4">
                        <h4>Absensi</h4>
                        <p>Input & kelola presensi pegawai</p>
                        <a href="{{ url('presensi') }}" class="btn btn-success">Masuk</a>
                    </div>
                </div>

                <!-- Menu Laporan -->
                <div class="col-12 col-md-4">
                    <div class="card text-center p-4">
                        <h4>Laporan</h4>
                        <p>Lihat laporan barang & absensi</p>
                        <a href="{{ url('laporan') }}" class="btn btn-warning">Masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
