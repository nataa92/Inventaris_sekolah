<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris Barang Perpustakaan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{font-family:'Plus Jakarta Sans',sans-serif}body{background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);min-height:100vh}.sidebar{height:100vh;overflow-y:auto;background:linear-gradient(135deg,#1e3c72 0%,#2a5298 50%,#667eea 100%);position:fixed;left:0;top:0;z-index:1000;box-shadow:5px 0 25px rgba(0,0,0,.1);width:250px}.sidebar::-webkit-scrollbar{width:5px}.sidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.3);border-radius:10px}.brand-header{padding:25px 20px;text-align:center;border-bottom:1px solid rgba(255,255,255,.1)}.brand-header h4{color:#fff;font-weight:800;margin:0}.brand-icon{width:60px;height:60px;background:linear-gradient(135deg,#ffd700,#ffed4e);border-radius:15px;display:inline-flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:10px;box-shadow:0 10px 25px rgba(255,215,0,.3);animation:float 3s ease-in-out infinite}@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}.sidebar .nav-link{color:rgba(255,255,255,.8);padding:14px 20px;border-radius:12px;margin-bottom:6px;transition:all .3s ease;font-weight:500;display:flex;align-items:center}.sidebar .nav-link:hover,.sidebar .nav-link.active{background:rgba(255,255,255,.15);color:#fff;transform:translateX(5px)}.sidebar .nav-link i{margin-right:12px;font-size:18px}.sidebar .nav-link.has-submenu{justify-content:space-between}.sidebar .nav-link.has-submenu .bi-chevron-down{transition:transform .3s ease;font-size:14px}.sidebar .nav-link.has-submenu[aria-expanded=true] .bi-chevron-down{transform:rotate(180deg)}.sidebar .submenu{list-style:none;padding-left:35px;padding-right:15px;margin-top:5px}.sidebar .submenu .nav-link{padding:10px 15px;font-size:.9rem;margin-bottom:2px;border-left:2px solid rgba(255,255,255,.2)}.sidebar .submenu .nav-link:hover,.sidebar .submenu .nav-link.active{border-left-color:#ffd700;background:rgba(255,255,255,.1);transform:translateX(0)}.sidebar .menu-label{color:rgba(255,255,255,.5);font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;padding:15px 20px 5px}.main-content{margin-left:250px;padding:30px}.top-navbar{background:#fff;padding:15px 25px;border-radius:15px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,.05);display:flex;justify-content:flex-end;align-items:center}.user-btn{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;border:none;padding:8px 18px;border-radius:12px;font-weight:600;display:flex;align-items:center;gap:10px;box-shadow:0 4px 15px rgba(102,126,234,.3)}.user-btn:hover{transform:translateY(-2px);color:#fff}.dropdown-menu-premium{border:none;border-radius:12px;padding:10px;box-shadow:0 10px 40px rgba(0,0,0,.15);margin-top:10px}.dropdown-menu-premium .dropdown-item{padding:10px 15px;border-radius:8px;font-weight:500}.dropdown-menu-premium .dropdown-item:hover{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff}.premium-card{background:#fff;border:none;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,.08);overflow:hidden}.premium-table thead{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff}.premium-table thead th{font-weight:600;text-transform:uppercase;letter-spacing:.5px;font-size:.85rem;padding:18px 15px;border:none}.premium-table tbody tr:hover{background:linear-gradient(90deg,rgba(102,126,234,.05),rgba(118,75,162,.05))}.premium-table tbody td{padding:15px;vertical-align:middle;border-color:#f0f0f0}.badge-premium{padding:8px 15px;border-radius:20px;font-weight:600;font-size:.8rem}.badge-success-premium{background:linear-gradient(135deg,#11998e,#38ef7d);color:#fff}.badge-warning-premium{background:linear-gradient(135deg,#fa709a,#fee140);color:#fff}.badge-danger-premium{background:linear-gradient(135deg,#ff6b6b,#ee5a6f);color:#fff}.page-header{background:#fff;padding:25px 30px;border-radius:20px;margin-bottom:25px;box-shadow:0 5px 20px rgba(0,0,0,.05)}.page-header h1{font-weight:800;color:#2c3e50;margin:0;font-size:1.8rem}.btn-add-premium{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;box-shadow:0 5px 20px rgba(102,126,234,.3);border:none;border-radius:12px;padding:10px 25px;font-weight:600;transition:all .3s ease}.btn-add-premium:hover{transform:translateY(-3px);color:#fff}.btn-submit-premium{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;padding:14px 35px;border-radius:12px;font-weight:700;border:none}.btn-premium{border:none;padding:8px 16px;border-radius:10px;font-weight:600;font-size:.85rem;transition:all .3s ease}.btn-edit{background:linear-gradient(135deg,#fa709a,#fee140);color:#fff}.btn-delete{background:linear-gradient(135deg,#ff6b6b,#ee5a6f);color:#fff}.btn-success-premium{background:linear-gradient(135deg,#11998e,#38ef7d);color:#fff}.form-premium{background:#fff;padding:35px;border-radius:20px;box-shadow:0 10px 40px rgba(0,0,0,.08)}.form-premium .form-label{font-weight:600;color:#2c3e50;margin-bottom:8px}.form-premium .form-control,.form-premium .form-select{border:2px solid #e9ecef;border-radius:12px;padding:12px 16px}.form-premium .form-control:focus,.form-premium .form-select:focus{border-color:#667eea;box-shadow:0 0 0 4px rgba(102,126,234,.1)}.alert-premium{border:none;border-radius:15px;padding:15px 25px;margin-bottom:20px}.alert-success-premium{background:linear-gradient(135deg,#11998e,#38ef7d);color:#fff}.alert-danger-premium{background:linear-gradient(135deg,#ff6b6b,#ee5a6f);color:#fff}.empty-state{text-align:center;padding:60px 20px;color:#95a5a6}.empty-state i{font-size:80px;margin-bottom:20px;opacity:.3}
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="brand-header">
            <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
            <h4>Inventaris</h4>
            <p class="text-white-50 mb-0" style="font-size:.75rem">SMK Negeri 4 Payakumbuh</p>
        </div>
        <ul class="nav flex-column p-3">
            <li class="menu-label">Utama</li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>

            <li class="menu-label">Inventaris</li>
            <li class="nav-item">
                <a class="nav-link has-submenu collapsed" data-bs-toggle="collapse" href="#menuMaster" aria-expanded="{{ request()->routeIs(['items.*','categories.*']) ? 'true' : 'false' }}">
                    <span><i class="bi bi-database-fill-gear"></i> Master Data</span><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs(['items.*','categories.*']) ? 'show' : '' }}" id="menuMaster">
                    <ul class="submenu nav flex-column">
                        <li><a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}"><i class="bi bi-box-seam"></i> Barang</a></li>
                        <li><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><i class="bi bi-tags"></i> Kategori</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link has-submenu collapsed" data-bs-toggle="collapse" href="#menuTransaksi" aria-expanded="{{ request()->routeIs(['borrowings.*']) ? 'true' : 'false' }}">
                    <span><i class="bi bi-arrow-left-right"></i> Transaksi</span><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs(['borrowings.*']) ? 'show' : '' }}" id="menuTransaksi">
                    <ul class="submenu nav flex-column">
                        <li><a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}" href="{{ route('borrowings.index') }}"><i class="bi bi-box-arrow-up-right"></i> Peminjaman</a></li>
                        <li><a class="nav-link {{ request()->routeIs('borrowings.return.*') ? 'active' : '' }}" href="{{ route('borrowings.return.index') }}"><i class="bi bi-box-arrow-in-down-left"></i> Pengembalian</a></li>
                    </ul>
                </div>
            </li>

            @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link has-submenu collapsed" data-bs-toggle="collapse" href="#menuLaporan" aria-expanded="{{ request()->routeIs('reports.*') ? 'true' : 'false' }}">
                    <span><i class="bi bi-file-earmark-bar-graph"></i> Laporan</span><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs('reports.*') ? 'show' : '' }}" id="menuLaporan">
                    <ul class="submenu nav flex-column">
                        <li><a class="nav-link {{ request()->routeIs('reports.items') ? 'active' : '' }}" href="{{ route('reports.items') }}"><i class="bi bi-file-pdf"></i> Laporan Barang</a></li>
                        <li><a class="nav-link {{ request()->routeIs('reports.stock') ? 'active' : '' }}" href="{{ route('reports.stock') }}"><i class="bi bi-boxes"></i> Laporan Stok</a></li>
                        <li><a class="nav-link {{ request()->routeIs('reports.borrowings') ? 'active' : '' }}" href="{{ route('reports.borrowings') }}"><i class="bi bi-clipboard-data"></i> Laporan Peminjaman</a></li>
                    </ul>
                </div>
            </li>
            <li class="menu-label">Sistem</li>
            <li class="nav-item">
                <a class="nav-link has-submenu collapsed" data-bs-toggle="collapse" href="#menuSetting" aria-expanded="{{ request()->routeIs('users.*') ? 'true' : 'false' }}">
                    <span><i class="bi bi-gear-fill"></i> Pengaturan</span><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs('users.*') ? 'show' : '' }}" id="menuSetting">
                    <ul class="submenu nav flex-column">
                        <li><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-people-fill"></i> User / Admin</a></li>
                    </ul>
                </div>
            </li>
            @endif
        </ul>
    </nav>

    <main class="main-content">
        <div class="top-navbar">
            @auth
            <div class="dropdown">
                <button class="user-btn dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                    <span class="badge badge-premium ms-2" style="background:rgba(255,255,255,.2);font-size:.7rem;padding:4px 10px">{{ strtoupper(Auth::user()->role) }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-premium dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-fill me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button></form></li>
                </ul>
            </div>
            @endauth
        </div>
        @if(session('success'))<div class="alert alert-premium alert-success-premium alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button></div>@endif
        @if($errors->any())<div class="alert alert-premium alert-danger-premium"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Error!</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>