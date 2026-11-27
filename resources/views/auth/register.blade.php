
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Asset Kelas</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .register-card {
            border: none;
            border-radius: 15px;
        }

        .register-card .card-body {
            padding: 35px;
        }

        .register-title {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            min-height: 45px;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn-register {
            min-height: 45px;
            border-radius: 8px;
            font-weight: 600;
        }

        @media (max-width: 576px) {
            .register-card .card-body {
                padding: 25px 20px;
            }

            .register-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row justify-content-center align-items-center min-vh-100 py-4">

            <div class="col-11 col-sm-9 col-md-7 col-lg-5">

                <div class="card register-card shadow">

                    <div class="card-body">

                        <h2 class="register-title text-center mb-2">
                            Register
                        </h2>

                        <p class="text-center text-muted mb-4">
                            Buat akun baru Asset Kelas
                        </p>

                        <form action="{{ route('register.store') }}" method="POST">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Masukkan nama"
                                    autocomplete="name"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Username
                                </label>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="Masukkan username"
                                    autocomplete="username"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    No Telepon
                                </label>

                                <input
                                    type="tel"
                                    name="no_telpon"
                                    class="form-control"
                                    placeholder="Masukkan nomor telepon"
                                    autocomplete="tel"
                                    required
                                >
                            </div>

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
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Konfirmasi Password
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary btn-register w-100"
                            >
                                Daftar
                            </button>

                        </form>

                        <p class="text-center mt-4 mb-0">
                            Sudah punya akun?

                            <a href="{{ route('login') }}"
                               class="text-decoration-none fw-semibold">
                                Login
                            </a>
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </div>

</body>
</html>
