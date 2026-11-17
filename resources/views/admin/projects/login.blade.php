<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Pages</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background: #f8f9fa;
        }

        body::before {
            content: "";
            position: fixed;
            inset: -8px;
            background-image: url('/images/bg-unpam.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(5px);
            z-index: -1;
        }

        .login-container {
            min-height: 100vh;
        }

        .login-card {
            width: 400px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
        }
    </style>
</head>

<body>

    <div class="container login-container d-flex justify-content-center align-items-center">

        <div class="card login-card shadow-lg p-4">

            <h3 class="text-center text-primary mb-4">Login</h3>

            <div class="card-body">

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="Masukkan email"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Login
                    </button>

                </form>
            </div>
        </div>
    </div>

</body>
</html>