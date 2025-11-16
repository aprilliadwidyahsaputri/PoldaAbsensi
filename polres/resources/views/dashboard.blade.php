@extends('template_home')

@section('title', 'Dashboard')

@section('content')
    <div class="container">
        <h3 class="mb-4">Dashboard</h3>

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
                        <a href="{{ url('absensi') }}" class="btn btn-success">Masuk</a>
                    </div>
                </div>

                <!-- Menu Laporan -->
                <div class="col-12 col-md-4">
                    <div class="card text-center p-4">
                        <h4>Laporan</h4>
                        <p>Lihat laporan barang & absensi</p>
                        <a href="{{ url('absensi/riwayat') }}" class="btn btn-warning">Masuk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
