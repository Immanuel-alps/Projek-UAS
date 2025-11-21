<!DOCTYPE html>
<html lang="id">

<head>
    {{-- Kode Head dan CSS Anda --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Beasiswa Sawit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS yang sudah Anda berikan */
        :root {
            --sawit-orange: #E86C1A;
            --sawit-green: #2B6C2E;
        }

        body {
            background: url("{{ asset('img/sawit.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
        }

        .overlay {
            background: rgba(255, 255, 255, 0.3);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(3px);
        }

        .login-card {
            position: relative;
            z-index: 2;
            background-color: #ffffffcc;
            border: none;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-sawit {
            background-color: var(--sawit-orange);
            border: none;
            color: white; /* Tambahkan agar teks jelas */
        }

        .btn-sawit:hover {
            background-color: #C3540F;
        }

        h4 {
            color: var(--sawit-green);
            font-weight: 700;
        }

        .form-control:focus {
            border-color: var(--sawit-orange);
            box-shadow: 0 0 0 0.2rem rgba(232, 108, 26, 0.25);
        }
    </style>
</head>

<body>

    <div class="overlay d-flex justify-content-center align-items-center vh-100">
        <div class="login-card shadow-lg" style="width: 22rem;">
            <h4 class="text-center mb-4">🌴 Login Beasiswa Sawit</h4>

            {{-- TAMPILKAN SESSION SUCCESS DARI LOGOUT --}}
            @if (session('success'))
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif
            
            {{-- TAMPILKAN ERROR DARI GAGAL LOGIN --}}
            @if (session('error'))
                <div class="alert alert-danger text-center">
                    <i class="fas fa-times-circle me-1"></i> {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="Masukkan username" value="{{ old('username') }}">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required
                        placeholder="Masukkan password">
                </div>

                <button type="submit" class="btn btn-sawit w-100 mt-3 fw-semibold">Login</button>
            </form>
        </div>
    </div>

</body>

</html>