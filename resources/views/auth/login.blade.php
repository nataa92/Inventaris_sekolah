<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Inventaris Barang Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;font-family:'Figtree',sans-serif}
        .lw{min-height:100vh;width:100%;background-image:linear-gradient(135deg,rgba(10,22,40,.88),rgba(26,58,107,.85) 40%,rgba(37,99,235,.8)),url('{{ asset("images/warehouse-bg.jpg") }}');background-size:cover;background-position:center;display:flex;align-items:center;justify-content:center;padding:30px;position:relative;overflow:hidden}
        .orb{position:absolute;border-radius:50%;filter:blur(100px);opacity:.25;animation:of 12s ease-in-out infinite}
        .o1{width:600px;height:600px;background:#2563eb;top:-200px;left:-200px}
        .o2{width:400px;height:400px;background:#3b82f6;bottom:-150px;right:-150px;animation-delay:-5s}
        @keyframes of{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(20px,-20px) scale(1.03)}}
        .lc{width:100%;max-width:580px;background:rgba(255,255,255,.08);backdrop-filter:blur(30px);border:1px solid rgba(255,255,255,.12);border-radius:32px;padding:60px 55px;box-shadow:0 30px 80px rgba(0,0,0,.45);z-index:10;animation:cs .7s cubic-bezier(.16,1,.3,1) forwards;opacity:0;transform:translateY(40px)}
        @keyframes cs{to{opacity:1;transform:translateY(0)}}
        .ll{display:flex;justify-content:center;margin-bottom:36px;position:relative}
        .ll-ring{width:120px;height:120px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.12),rgba(255,255,255,.02));display:flex;align-items:center;justify-content:center;position:relative;box-shadow:0 15px 40px rgba(0,0,0,.35),inset 0 0 0 1px rgba(255,255,255,.15);perspective:600px}
        .ll-ring::before{content:'';position:absolute;inset:-6px;border-radius:50%;border:1.5px solid rgba(96,165,250,.4);border-top-color:#ffd700;animation:ringspin 6s linear infinite}
        .ll-ring::after{content:'';position:absolute;inset:-14px;border-radius:50%;border:1px solid rgba(96,165,250,.15)}
        @keyframes ringspin{to{transform:rotate(360deg)}}
        .ll img{height:96px;width:96px;object-fit:cover;border-radius:50%;filter:drop-shadow(0 4px 15px rgba(0,0,0,.3));animation:coinspin 4s linear infinite;transform-style:preserve-3d}@keyframes coinspin{0%{transform:rotateY(0deg)}100%{transform:rotateY(360deg)}}
        .lt{color:#fff;font-weight:800;font-size:1.7rem;text-align:center;margin-bottom:8px}
        .ls{color:rgba(255,255,255,.6);font-size:.9rem;text-align:center;margin-bottom:40px}
        .lig{position:relative;margin-bottom:20px}
        .li{width:100%;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.15);border-radius:16px;padding:18px 20px 18px 52px;color:#fff;font-size:1rem;transition:all .3s;outline:none;box-sizing:border-box}
        .li::placeholder{color:rgba(255,255,255,.35)}
        .li:focus{border-color:#3b82f6;background:rgba(255,255,255,.12);box-shadow:0 0 0 4px rgba(59,130,246,.15)}
        .lic{position:absolute;left:18px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.4);font-size:20px;z-index:2}
        .li:focus~.lic,.li:not(:placeholder-shown)~.lic{color:#60a5fa}
        .ld{display:flex;align-items:center;gap:16px;margin:28px 0;color:rgba(255,255,255,.3);font-size:.8rem;font-weight:600}
        .ld::before,.ld::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.15)}
        .lo{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px}
        .lch{display:flex;align-items:center;gap:10px;cursor:pointer}
        .lch input{appearance:none;width:20px;height:20px;border:1.5px solid rgba(255,255,255,.25);border-radius:6px;background:rgba(255,255,255,.06);cursor:pointer;position:relative}
        .lch input:checked{background:linear-gradient(135deg,#2563eb,#3b82f6);border-color:transparent}
        .lch input:checked::after{content:'?';position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:#fff;font-size:13px;font-weight:bold}
        .lch span{color:rgba(255,255,255,.6);font-size:.85rem}
        .lb{width:100%;padding:18px;border:none;border-radius:16px;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;font-weight:700;font-size:1.05rem;cursor:pointer;transition:all .3s;box-shadow:0 12px 35px rgba(37,99,235,.4)}
        .lb:hover{transform:translateY(-3px);box-shadow:0 18px 45px rgba(37,99,235,.55)}
        .le{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.25);border-radius:14px;padding:14px 18px;margin-bottom:24px;color:#fca5a5;font-size:.85rem}
        .lf{text-align:center;margin-top:32px;color:rgba(255,255,255,.35);font-size:.8rem}
    </style>
</head>
<body>
    <div class="lw">
        <div class="orb o1"></div>
        <div class="orb o2"></div>
        <div class="lc">
            <div class="ll">
                <div class="ll-ring">
                    <img src="{{ asset('images/logo-smkn4.png') }}" alt="Logo SMKN 4">
                </div>
            </div>
            <h1 class="lt">INVENTARIS BARANG PERPUSTAKAAN</h1>
            <p class="ls">Website Syafriradinata � Sistem Inventaris Digital</p>

            @if(session('status'))
                <div class="le" style="background:rgba(56,239,125,.15);border-color:rgba(56,239,125,.25);color:#86efac">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="le">
                    <strong>Gagal Login!</strong>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="lig">
                    <input type="email" name="email" class="li" value="{{ old('email') }}" required autofocus placeholder="Email">
                    <i class="bi bi-person-fill lic"></i>
                </div>
                <div class="lig">
                    <input type="password" name="password" class="li" required placeholder="Kata sandi">
                    <i class="bi bi-lock-fill lic"></i>
                </div>
                <div class="ld">ATAU</div>
                <div class="lo">
                    <label class="lch"><input type="checkbox" name="remember"><span>Ingat saya</span></label>
                </div>
                <button type="submit" class="lb">Masuk ke Sistem</button>
            </form>
            <div class="lf">&copy; {{ date('Y') }} RPL � SMKN 4 Payakumbuh</div>
        </div>
    </div>
</body>
</html>
