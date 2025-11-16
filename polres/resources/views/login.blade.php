<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polresta - Login</title>

    <!-- Favicon -->
    <link rel="Shortcut icon" href="{{ asset('images/') }}" alt="">

    <!-- Bootstrap & Custom CSS -->
    <link rel="stylesheet" crossorigin href="{{ asset('compiled/css/app.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('compiled/css/auth.css') }}">
    <style>
        body {
            background: #fff;
            font-family: 'Poppins', sans-serif;
        }

        /* Navbar */
        .navbar {
            background: #fff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: bold;
            color: #333 !important;
        }

        /* Login Card */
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

        /* Register link */
        .register-link {
            color: purple;
            font-weight: 500;
            text-decoration: none;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 80px;
            color: #444;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- Login Section -->
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="text-center">

            <!-- Logo + Title -->
            <div class="mb-3">
                <img src="{{ asset('images/') }}" alt="Logo" width="70" class="mb-2">
                <h4 class="fw-bold">Polresta</h4>
            </div>

            <!-- Login Card -->
            <div class="login-card">
                <h5 class="mb-4">Login</h5>
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>
                    <button type="submit" class="btn btn-login text-white">Login</button>
                </form>
                <div class="mt-3">
                    <a href="{{ url('register') }}" class="register-link">Register Disini</a>
                </div>
            </div>

        </div>
    </div>


    <!-- Footer -->
    <div class="footer">
        Polresta Palangka Raya
    </div>

    @include('sweetalert::alert')

    <!-- Scripts -->
    <script src="{{ asset('compiled/js/app.js') }}"></script>
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}'
            })
        </script>
    @endif

</body>

</html>
