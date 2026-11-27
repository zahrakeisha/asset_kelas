
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Asset Kelas</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .login-card {
            border: none;
            border-radius: 15px;
        }

        .login-card .card-body {
            padding: 35px;
        }

        .login-title {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            min-height: 45px;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn-login {
            min-height: 45px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-back {
    display: block;
    width: fit-content;
    margin: 20px auto 0;
    text-align: center;
}

        .btn-back:hover {
            color: #4338ca;
        }

        @media (max-width: 576px) {
            .login-card .card-body {
                padding: 25px 20px;
            }

            .login-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row justify-content-center align-items-center min-vh-100 py-4">

            <div class="col-11 col-sm-9 col-md-6 col-lg-4">

                <div class="card login-card shadow">

                    <div class="card-body">

                        
                        <h2 class="login-title text-center mb-2">
                            Login
                        </h2>

                        <p class="text-center text-muted mb-4">
                            Silakan masuk ke akun Asset Kelas
                        </p>

                        <form action="{{ route('login.store') }}" method="POST">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Masukkan email"
                                    autocomplete="email"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary btn-login w-100"
                            >
                                Login
                            </button>

                        </form>

                        <p class="text-center mt-4 mb-0">
                            Belum punya akun?

                            <a href="{{ route('register') }}"
                               class="text-decoration-none fw-semibold">
                                Daftar
                            </a>
                        </p>

                        {{-- Kembali ke Welcome --}}
                        <a href="{{ url('/') }}" class="btn-back">
    Kembali ke Halaman Utama
</a>


                    </div>

                </div>

            </div>

        </div>
    </div>

</body>
</html>
