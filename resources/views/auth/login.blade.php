
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Bento Kopi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #edf3ed, #f8faf7);
        }

        .login-container {
            width: 100%;
            max-width: 410px;
            padding: 38px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(32, 61, 45, 0.10);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #203D2D;
            color: white;
            border-radius: 15px;
            font-size: 27px;
        }

        h2 {
            color: #203D2D;
            font-size: 25px;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #34483a;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce5dd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #203D2D;
            box-shadow: 0 0 0 3px rgba(32, 61, 45, 0.08);
        }

        .remember-group {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 2px 0 23px;
        }

        .remember-group input {
            width: 16px;
            height: 16px;
            accent-color: #203D2D;
            cursor: pointer;
        }

        .remember-group label {
            color: #68736a;
            font-size: 13px;
            cursor: pointer;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            background: #203D2D;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #31583d;
            transform: translateY(-1px);
        }

        .back-menu {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            margin-top: 23px;
            padding-top: 19px;
            border-top: 1px solid #edf0ed;
            color: #203D2D;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-menu:hover {
            color: #6b956f;
        }

        .error {
            padding: 11px 13px;
            margin-bottom: 18px;
            background: #fff0f0;
            border: 1px solid #f5cccc;
            border-radius: 7px;
            color: #c0392b;
            font-size: 13px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #a0a9a1;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 30px 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        {{-- HEADER --}}
        <div class="login-header">

            <h2>BENTO KOPI</h2>

            <p class="subtitle">
                Silakan login untuk mengakses halaman administrator.
            </p>
        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM LOGIN --}}
        <form action="{{ route('login.action') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            {{-- INGAT SAYA --}}
            <div class="remember-group">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >

                <label for="remember">Ingat Saya</label>
            </div>

            <button type="submit" class="login-button">
                Login
            </button>

        </form>

        {{-- KEMBALI KE MENU --}}
        <a href="{{ url('/menus') }}" class="back-menu">
            <span>&larr;</span>
            Kembali ke Menu
        </a>

        <div class="footer">
            &copy; {{ date('Y') }} Bento Kopi. All Rights Reserved.
        </div>

    </div>

</body>
</html>
