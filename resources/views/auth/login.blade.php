<!DOCTYPE html>
<html lang="id" class="h-full bg-surface">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Petugas Loket - SIP-AKTA PA SUMBER</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fff8f3;
            color: #201b11;
        }
    </style>
</head>
<body class="h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-b from-surface-container to-surface">

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center px-4">
        <!-- Logo Emblem -->
        <div class="mx-auto w-16 h-16 rounded-2xl bg-secondary text-on-secondary flex items-center justify-center shadow-lg mb-4">
            <span class="material-symbols-outlined text-[34px]">gavel</span>
        </div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary text-on-secondary text-xs font-bold uppercase tracking-wider mb-2">
            Meja III • Loket Arsip Fisik
        </div>
        <h1 class="text-2xl font-black text-on-surface tracking-tight">SIP-AKTA PA SUMBER</h1>
        <p class="text-xs text-on-surface-variant font-medium mt-0.5">Sistem Pelacakan &amp; Verifikasi Pengambilan Akta Cerai</p>
        <p class="text-[11px] text-on-surface-variant/70">Pengadilan Agama Sumber Kelas IA</p>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md px-4">
        <div class="bg-surface-container-lowest py-8 px-6 sm:px-10 shadow-xl rounded-2xl border border-outline-variant/40 text-on-surface">

            <div class="border-b border-surface-container pb-4 mb-6">
                <h2 class="text-base font-bold text-on-surface">Masuk Petugas Loket</h2>
                <p class="text-xs text-on-surface-variant mt-0.5">Silakan masuk menggunakan akun petugas resmi Pengadilan Agama Sumber.</p>
            </div>

            @if ($errors->has('login'))
                <div class="mb-4 bg-error-container border border-error/30 text-on-error-container p-3 rounded-xl text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-error shrink-0">error</span>
                    <span>{{ $errors->first('login') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Username or Email Input -->
                <div>
                    <label for="login" class="block text-xs font-bold text-on-surface mb-1">Username / Email Petugas</label>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                            <span class="material-symbols-outlined text-[19px]">account_circle</span>
                        </div>
                        <input type="text" name="login" id="login" value="{{ old('login', 'petugas') }}" required autofocus placeholder="petugas"
                            class="block w-full pl-10 pr-3 py-2.5 text-sm border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary/40 focus:border-secondary bg-primary-container text-on-surface font-medium transition">
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi</label>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                            <span class="material-symbols-outlined text-[19px]">lock</span>
                        </div>
                        <input type="password" name="password" id="password" value="petugas123" required placeholder="petugas123"
                            class="block w-full pl-10 pr-3 py-2.5 text-sm border border-outline-variant rounded-xl focus:ring-2 focus:ring-secondary/40 focus:border-secondary bg-primary-container text-on-surface font-medium transition">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-secondary rounded border-outline-variant focus:ring-secondary">
                        <span class="text-on-surface-variant">Ingat sesi saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full mt-2 py-3 px-4 bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-xs rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span>Masuk ke Sistem Loket</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <!-- Credential Note Helper -->
            <div class="mt-6 pt-4 border-t border-surface-container bg-primary-container/60 -mx-6 -mb-8 px-6 py-4 rounded-b-2xl">
                <div class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">verified_user</span>
                    <div class="text-[11px] text-on-surface leading-relaxed">
                        <strong class="font-bold text-secondary">Akun Petugas Terdaftar:</strong><br>
                        Username: <code class="bg-surface-container-lowest px-1.5 py-0.5 rounded border border-outline-variant font-mono font-bold text-on-surface">petugas</code><br>
                        Kata Sandi: <code class="bg-surface-container-lowest px-1.5 py-0.5 rounded border border-outline-variant font-mono font-bold text-on-surface">petugas123</code>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
