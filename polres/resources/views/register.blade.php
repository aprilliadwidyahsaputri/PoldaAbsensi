<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Polresta Palangka Raya</title>

    <link rel="shortcut icon" href="{{ asset('images/') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('compiled/css/app.css') }}" crossorigin>
    <link rel="stylesheet" href="{{ asset('compiled/css/auth.css') }}" crossorigin>

    <style>
        body {
            background: #fff;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            max-width: 350px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background: #fff;
            text-align: center;
        }

        .btn-login {
            background: #fbbf24;
            border: none;
            width: 100%;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #f59e0b;
        }

        .register-link {
            color: purple;
            font-weight: 500;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="text-center">

            <!-- Logo + Judul -->
            <div class="mb-3">
                <img src="{{ asset('images/') }}" alt="Logo" width="70" class="mb-2">
                <h4 class="fw-bold">Polresta Palangka Raya</h4>
            </div>

            <!-- Register Card -->
            <div class="login-card">
                <h5 class="mb-4">Register</h5>
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="nama_pegawai" class="form-control" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="alamat" class="form-control" placeholder="Alamat" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" name="no_telp" class="form-control" placeholder="Nomor Telepon" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-login text-white">Register</button>
                </form>
                <div class="mt-3">
                    <p class="text-gray-600">Sudah punya akun?
                        <a href="{{ url('login') }}" class="register-link">Login Disini</a>
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Script bawaan -->
    <script src="{{ asset('compiled/js/app.js') }}"></script>
    @include('sweetalert::alert')
</body>

</html>
