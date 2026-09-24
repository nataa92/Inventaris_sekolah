<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota - Perpustakaan Digital SMKN 4 Payakumbuh</title>
    
    <!-- Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* === CONTAINER FULLSCREEN === */
        body, html {
            width: 100%;
            height: 100vh;
            overflow-x: hidden;
        }

        .perpus-wrapper {
            width: 100vw;
            min-height: 100vh;
            /* Gradient Biru Portal PNRI */
            background: radial-gradient(circle at 50% 20%, #1e528e 0%, #0d2f57 60%, #05162d 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 30px 20px 20px 20px;
            position: relative;
        }

        /* Pattern Background Grid Glowing */
        .perpus-wrapper::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: 
                radial-gradient(circle at 50% 30%, rgba(0, 195, 255, 0.15) 0%, transparent 60%),
                repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.02) 0, rgba(255, 255, 255, 0.02) 1px, transparent 1px, transparent 40px),
                repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.02) 0, rgba(255, 255, 255, 0.02) 1px, transparent 1px, transparent 40px);
            pointer-events: none;
        }

        .perpus-container {
            width: 100%;
            max-width: 480px; /* Ukuran pas untuk form registrasi di tengah */
            margin: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 10;
        }

        /* === HEADER BANNER === */
        .register-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: 2.4rem;
            font-weight: 900;
            color: #f97316; /* Oranye khas PNRI */
            line-height: 1.1;
            margin-bottom: 6px;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
        }

        .hero-subtitle {
            font-size: 0.95rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* === FORM REGISTRASI BOX === */
        .register-box {
            width: 100%;
            background: rgba(15, 38, 70, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6);
            color: #ffffff;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            color: #e2e8f0;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .form-input {
            width: 100%;
            padding: 11px 14px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #94a3b8;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
        }

        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(180deg, #f97316 0%, #ea580c 100%); /* Tombol Oranye Registrasi */
            border: 1px solid #f97316;
            border-radius: 8px;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 6px 15px rgba(249, 115, 22, 0.4);
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: linear-gradient(180deg, #fb923c 0%, #f97316 100%);
        }

        .btn-action-row {
            display: flex;
            justify-content: center;
            margin-top: 18px;
            font-size: 0.88rem;
        }

        .btn-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .btn-link:hover {
            color: #00d2ff;
            text-decoration: underline;
        }

        .error-box {
            background: rgba(220, 38, 38, 0.25);
            border: 1px solid #ef4444;
            color: #fca5a5;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 18px;
        }

        /* === FOOTER === */
        .portal-footer {
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #94a3b8;
            font-size: 0.85rem;
            padding-top: 15px;
        }

        @media (max-width: 520px) {
            .hero-title { font-size: 1.9rem; }
            .register-box { padding: 22px; }
        }
    </style>
</head>
<body>

    <div class="perpus-wrapper">
        
        <div class="perpus-container">
            
            <!-- === HEADER BANNER (TANPA FOTO) === -->
            <div class="register-header">
                <h1 class="hero-title">Daftar Anggota</h1>
                <div class="hero-subtitle">INVENTARIS PERPUSTAKAAN DIGITAL - SMKN 4</div>
            </div>

            <!-- === FORM REGISTRASI KANAN === -->
            <div class="register-box">
                
                @if ($errors->any())
                    <div class="error-box">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" name="name" class="form-input" 
                               value="{{ old('name') }}" required autofocus placeholder="Masukkan Nama Lengkap">
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email / No. Anggota</label>
                        <input id="email" type="email" name="email" class="form-input" 
                               value="{{ old('email') }}" required placeholder="Masukkan Email">
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-input" 
                               required autocomplete="new-password" placeholder="Buat Password">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" 
                               required autocomplete="new-password" placeholder="Ulangi Password">
                    </div>

                    <!-- Tombol Daftar -->
                    <button type="submit" class="btn-submit">
                        Daftar Anggota Baru
                    </button>

                    <!-- Link Kembali ke Login -->
                    <div class="btn-action-row">
                        <span style="color: #94a3b8; margin-right: 6px;">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="btn-link">Masuk Sekarang</a>
                    </div>
                </form>

            </div>

        </div>

        <!-- Footer Logo -->
        <div class="portal-footer">
            <img src="{{ asset('images/logo-rpl.png') }}" alt="Logo RPL" style="height: 28px;">
            <span>&copy; {{ date('Y') }} Perpustakaan SMK Negeri 4 Payakumbuh</span>
        </div>

    </div>

</body>
</html>