<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f4f3">
    <title>Masuk Petugas Loket - SIP-AKTA PA Sumber</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1f2937;
            background: #f3f4f3;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            padding: 48px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f3f4f3;
        }

        .login-shell {
            width: 100%;
            max-width: 365px;
        }

        .brand {
            margin-bottom: 19px;
            text-align: center;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #00843d;
            color: #fff;
            box-shadow: 0 3px 7px rgb(0 0 0 / 16%);
        }

        .brand-mark .material-symbols-outlined {
            font-size: 28px;
        }

        .brand-tag {
            display: inline-block;
            margin-bottom: 9px;
            padding: 4px 13px;
            border-radius: 999px;
            background: #00843d;
            color: #fff;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .04em;
            line-height: 1.25;
            text-transform: uppercase;
        }

        .brand h1 {
            margin: 0;
            color: #1f2937;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.35;
        }

        .brand p {
            margin: 3px 0 0;
            color: #425064;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.5;
        }

        .brand .court-name {
            margin-top: 0;
            color: #8a958d;
            font-size: 10px;
            font-weight: 500;
        }

        .login-card {
            padding: 24px 23px 22px;
            border: 1px solid #e4e7e5;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 10px 25px rgb(30 41 35 / 9%);
        }

        .card-heading {
            margin-bottom: 17px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e8eae8;
        }

        .card-heading h2 {
            margin: 0;
            color: #263448;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .card-heading p {
            margin: 5px 0 0;
            color: #849188;
            font-size: 10px;
            line-height: 1.7;
        }

        .alert {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 15px;
            padding: 10px 11px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.5;
        }

        .alert .material-symbols-outlined {
            flex: 0 0 auto;
            font-size: 18px;
        }

        .alert-error {
            border-color: #f2caca;
            background: #fff3f2;
            color: #a63030;
        }

        .alert-success {
            border-color: #bfe5ce;
            background: #effaf3;
            color: #176b3d;
        }

        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            margin-bottom: 5px;
            color: #253247;
            font-size: 10px;
            font-weight: 800;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 11px;
            color: #829188;
            font-size: 18px;
            pointer-events: none;
            transform: translateY(-50%);
        }

        .field input[type="text"],
        .field input[type="password"] {
            width: 100%;
            height: 36px;
            padding: 0 12px 0 36px;
            border: 1px solid #e0e3e1;
            border-radius: 10px;
            outline: none;
            background: #f2f3f2;
            color: #263448;
            font: inherit;
            font-size: 12px;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .field input::placeholder {
            color: #87938b;
            opacity: 1;
        }

        .field input:focus {
            border-color: #00843d;
            background: #fff;
            box-shadow: 0 0 0 3px rgb(0 132 61 / 12%);
        }

        .field-error {
            margin: 5px 0 0;
            color: #a63030;
            font-size: 11px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            margin: 1px 0 18px;
        }

        .remember-row label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #78867c;
            cursor: pointer;
            font-size: 10px;
            user-select: none;
        }

        .remember-row input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: #00843d;
        }

        .submit-button {
            width: 100%;
            min-height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 10px;
            background: #00843d;
            color: #fff;
            box-shadow: 0 3px 5px rgb(0 0 0 / 18%);
            cursor: pointer;
            font: inherit;
            font-size: 11px;
            font-weight: 700;
            transition: background .15s ease, box-shadow .15s ease;
        }

        .submit-button:hover {
            background: #006f33;
            box-shadow: 0 5px 10px rgb(0 0 0 / 17%);
        }

        .submit-button:focus-visible {
            outline: 3px solid rgb(0 132 61 / 30%);
            outline-offset: 3px;
        }

        .submit-button .material-symbols-outlined {
            font-size: 17px;
        }

        @media (max-width: 420px) {
            body {
                padding: 32px 16px;
            }

            .login-card {
                padding: 22px 19px 20px;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <header class="brand">
            <div class="brand-mark" aria-hidden="true">
                <span class="material-symbols-outlined">gavel</span>
            </div>
            <div class="brand-tag">Meja III &bull; Loket Arsip Fisik</div>
            <h1>SIP-AKTA PA SUMBER</h1>
            <p>Sistem Pelacakan &amp; Verifikasi Pengambilan Akta Cerai</p>
            <p class="court-name">Pengadilan Agama Sumber Kelas IA</p>
        </header>

        <section class="login-card" aria-labelledby="login-heading">
            <div class="card-heading">
                <h2 id="login-heading">Masuk Petugas Loket</h2>
                <p>Silakan masuk menggunakan akun petugas resmi Pengadilan Agama Sumber.</p>
            </div>

            @if ($errors->has('login'))
                <div class="alert alert-error" role="alert">
                    <span class="material-symbols-outlined" aria-hidden="true">error</span>
                    <span>{{ $errors->first('login') }}</span>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success" role="status">
                    <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <span class="material-symbols-outlined" aria-hidden="true">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="login">Username / Email Petugas</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon" aria-hidden="true">account_circle</span>
                        <input type="text" name="login" id="login" value="{{ old('login') }}" required autofocus autocomplete="username" placeholder="Masukkan Username atau Email">
                    </div>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <span class="material-symbols-outlined input-icon" aria-hidden="true">lock</span>
                        <input type="password" name="password" id="password" required autocomplete="current-password" placeholder="Masukkan password">
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="remember-row">
                    <label for="remember">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" class="submit-button">
                    <span>Masuk ke Sistem Loket</span>
                    <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                </button>
            </form>
        </section>
    </main>
</body>
</html>
