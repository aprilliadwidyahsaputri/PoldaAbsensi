<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polresta - @yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background: #1e293b;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #334155;
        }

        .navbar {
            background: #fbbf24;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h5 class="text-center mb-4">Polresta</h5>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('dashboard') }}">Pegawai</a>
                    <a href="{{ route('dashboard') }}">Admin</a>
                    <a href="{{ route('riwayat') }}">Absensi</a>
                    <a href="{{ route('dashboard') }}">Barang</a>
                    <a href="{{ route('pegawai.absensi.riwayat') }}">Laporan</a>

                {{-- Menu dinamis berdasarkan role --}}
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="#">Pegawai</a>
                    <a href="#">Barang</a>
                    <a href="{{ route('pegawai.absensi') }}">Absensi</a>
                    <a href="{{ route('pegawai.absensi.riwayat') }}">Riwayat Absensi</a>
                    <a href="{{ route('pegawai.absensi.riwayat') }}">Laporan</a>
                @else
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('pegawai.absensi') }}">Absensi</a>
                    <a href="{{ route('pegawai.absensi.riwayat') }}">Riwayat Absensi</a>
                    <a href="{{ route('pegawai.absensi.riwayat') }}">Laporan</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">Logout</button>
                </form>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light px-3">
                    <div class="container-fluid">
                        <span class="fw-bold">Halo, {{ auth()->user()->username }}</span>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="p-4">
                    @yield('content')
                </div>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('sweetalert::alert')

</body>

</html>
