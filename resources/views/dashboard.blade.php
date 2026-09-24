@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
.hero-banner{position:relative;background:linear-gradient(135deg,#1e3c72 0%,#2a5298 50%,#667eea 100%);border-radius:24px;padding:40px 45px;margin-bottom:28px;overflow:hidden;box-shadow:0 20px 50px rgba(30,60,114,.3)}
.hero-banner::before{content:'';position:absolute;top:-60px;right:-60px;width:220px;height:220px;background:radial-gradient(circle,rgba(255,215,0,.25),transparent 70%);border-radius:50%}
.hero-banner::after{content:'';position:absolute;bottom:-80px;left:30%;width:260px;height:260px;background:radial-gradient(circle,rgba(255,255,255,.08),transparent 70%);border-radius:50%}
.hero-banner h2{color:#fff;font-weight:800;margin:0;position:relative;z-index:1}
.hero-banner p{color:rgba(255,255,255,.75);margin:6px 0 0;position:relative;z-index:1}
.hero-date{color:#ffd700;font-weight:600;font-size:.9rem;position:relative;z-index:1}

.stat-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:22px;margin-bottom:28px}
@media (max-width:1200px){.stat-grid{grid-template-columns:repeat(3,1fr)}}
@media (max-width:768px){.stat-grid{grid-template-columns:repeat(2,1fr)}}
@media (max-width:480px){.stat-grid{grid-template-columns:1fr}}

.stat-card-x{background:#fff;border-radius:20px;padding:26px 22px;position:relative;overflow:hidden;box-shadow:0 10px 35px rgba(0,0,0,.06);transition:all .35s ease;border:1px solid rgba(0,0,0,.03)}
.stat-card-x:hover{transform:translateY(-8px);box-shadow:0 20px 45px rgba(0,0,0,.12)}
.stat-card-x:hover .ghost-icon{transform:scale(1.08) rotate(-8deg);opacity:.16}
.stat-card-x .accent-bar{position:absolute;top:0;left:0;right:0;height:4px;z-index:2}
.stat-card-x .ghost-icon{position:absolute;right:-18px;bottom:-22px;font-size:118px;line-height:1;opacity:.09;z-index:0;transition:all .4s ease;pointer-events:none}
.stat-card-x .card-content{position:relative;z-index:1}
.stat-card-x .icon-wrap{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:16px;box-shadow:0 8px 20px rgba(0,0,0,.12)}
.stat-card-x .stat-value{font-size:2.1rem;font-weight:800;color:#1e293b;margin:0;line-height:1}
.stat-card-x .stat-label{color:#94a3b8;font-weight:600;font-size:.82rem;margin-top:6px;text-transform:uppercase;letter-spacing:.5px}

.section-title{font-weight:800;color:#1e293b;font-size:1.15rem;margin-bottom:20px;display:flex;align-items:center;gap:10px}
.section-title i{color:#667eea}

.low-stock-item{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-radius:14px;transition:.25s;border:1px solid #f1f3f8;margin-bottom:10px}
.low-stock-item:hover{background:linear-gradient(90deg,rgba(255,107,107,.06),transparent);border-color:rgba(255,107,107,.25)}
.low-stock-item .name{font-weight:700;color:#1e293b;font-size:.92rem}
.low-stock-item .cat{color:#94a3b8;font-size:.78rem}
.stock-pill{font-weight:700;font-size:.85rem;padding:6px 14px;border-radius:20px;color:#fff}

.activity-item{display:flex;align-items:center;gap:14px;padding:14px 18px;border-radius:14px;transition:.25s;border:1px solid #f1f3f8;margin-bottom:10px}
.activity-item:hover{background:linear-gradient(90deg,rgba(102,126,234,.05),transparent);border-color:rgba(102,126,234,.2)}
.activity-avatar{width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#667eea,#764ba2);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.95rem;flex-shrink:0}
.activity-item .who{font-weight:700;color:#1e293b;font-size:.9rem;margin:0}
.activity-item .what{color:#94a3b8;font-size:.78rem;margin:0}

.empty-mini{text-align:center;padding:35px 15px;color:#c3cbd6}
.empty-mini i{font-size:42px;opacity:.4;display:block;margin-bottom:10px}
</style>

<div class="hero-banner">
    <div class="hero-date"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
    <h2 class="mt-2">Selamat Datang, {{ explode(' ', Auth::user()->name)[0] }} <i class="bi bi-stars" style="color:#ffd700"></i></h2>
    <p>Berikut ringkasan kondisi inventaris barang perpustakaan hari ini.</p>
</div>

<div class="stat-grid">
    <div class="stat-card-x">
        <div class="accent-bar" style="background:linear-gradient(90deg,#667eea,#764ba2)"></div>
        <i class="ghost-icon bi bi-box-seam-fill" style="color:#667eea"></i>
        <div class="card-content">
            <div class="icon-wrap" style="background:rgba(102,126,234,.12);color:#667eea"><i class="bi bi-box-seam-fill"></i></div>
            <h2 class="stat-value" data-count="{{ $totalItems }}">0</h2>
            <div class="stat-label">Total Barang</div>
        </div>
    </div>
    <div class="stat-card-x">
        <div class="accent-bar" style="background:linear-gradient(90deg,#fa709a,#fee140)"></div>
        <i class="ghost-icon bi bi-tags-fill" style="color:#fa709a"></i>
        <div class="card-content">
            <div class="icon-wrap" style="background:rgba(250,112,154,.12);color:#fa709a"><i class="bi bi-tags-fill"></i></div>
            <h2 class="stat-value" data-count="{{ $totalCategories }}">0</h2>
            <div class="stat-label">Total Kategori</div>
        </div>
    </div>
    <div class="stat-card-x">
        <div class="accent-bar" style="background:linear-gradient(90deg,#11998e,#38ef7d)"></div>
        <i class="ghost-icon bi bi-boxes" style="color:#11998e"></i>
        <div class="card-content">
            <div class="icon-wrap" style="background:rgba(17,153,142,.12);color:#11998e"><i class="bi bi-boxes"></i></div>
            <h2 class="stat-value" data-count="{{ $totalStock }}">0</h2>
            <div class="stat-label">Total Stok</div>
        </div>
    </div>
    <div class="stat-card-x">
        <div class="accent-bar" style="background:linear-gradient(90deg,#ffd700,#ff9d00)"></div>
        <i class="ghost-icon bi bi-arrow-left-right" style="color:#e6a100"></i>
        <div class="card-content">
            <div class="icon-wrap" style="background:rgba(255,180,0,.14);color:#e6a100"><i class="bi bi-arrow-left-right"></i></div>
            <h2 class="stat-value" data-count="{{ $borrowed }}">0</h2>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="stat-card-x">
        <div class="accent-bar" style="background:linear-gradient(90deg,#ff6b6b,#ee5a6f)"></div>
        <i class="ghost-icon bi bi-exclamation-triangle-fill" style="color:#ff6b6b"></i>
        <div class="card-content">
            <div class="icon-wrap" style="background:rgba(255,107,107,.12);color:#ff6b6b"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <h2 class="stat-value" data-count="{{ $late }}">0</h2>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="premium-card p-4">
            <div class="section-title"><i class="bi bi-exclamation-circle-fill"></i> Stok Menipis</div>
            @forelse($lowStock as $item)
                <div class="low-stock-item">
                    <div>
                        <div class="name">{{ $item->name }}</div>
                        <div class="cat">{{ $item->category->name ?? '-' }} &middot; {{ $item->unit ?? 'pcs' }}</div>
                    </div>
                    @if($item->stock <= 0)
                        <span class="stock-pill" style="background:linear-gradient(135deg,#ff6b6b,#ee5a6f)">Habis</span>
                    @else
                        <span class="stock-pill" style="background:linear-gradient(135deg,#fa709a,#fee140)">{{ $item->stock }} Stok</span>
                    @endif
                </div>
            @empty
                <div class="empty-mini">
                    <i class="bi bi-check-circle"></i>
                    Semua stok barang dalam kondisi aman
                </div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="premium-card p-4">
            <div class="section-title"><i class="bi bi-clock-history"></i> Aktivitas Peminjaman Terbaru</div>
            @forelse($recentBorrowings as $borrow)
                <div class="activity-item">
                    <div class="activity-avatar">{{ strtoupper(substr($borrow->borrower_name, 0, 1)) }}</div>
                    <div class="flex-grow-1">
                        <p class="who">{{ $borrow->borrower_name }}</p>
                        <p class="what">{{ $borrow->item->name ?? 'Barang tidak ditemukan' }} &middot; {{ $borrow->borrow_date?->format('d M Y') }}</p>
                    </div>
                    @if($borrow->status == 'dikembalikan')
                        <span class="badge badge-premium badge-success-premium">Kembali</span>
                    @elseif($borrow->status == 'terlambat')
                        <span class="badge badge-premium badge-danger-premium">Terlambat</span>
                    @else
                        <span class="badge badge-premium badge-warning-premium">Dipinjam</span>
                    @endif
                </div>
            @empty
                <div class="empty-mini">
                    <i class="bi bi-inbox"></i>
                    Belum ada aktivitas peminjaman
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.stat-value').forEach(el => {
    const target = parseInt(el.getAttribute('data-count')) || 0;
    const duration = 900;
    const start = performance.now();
    function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(eased * target).toLocaleString('id-ID');
        if (progress < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
});
</script>
@endpush

@endsection
