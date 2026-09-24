@extends('layouts.app')
@section('title', 'Peminjaman Barang')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#1e293b;">
            <i class="bi bi-box-arrow-up-right me-2" style="color:#7c3aed;"></i>Peminjaman Barang
        </h4>
        <p class="mb-0" style="color:#64748b;font-size:13px;">
            Daftar seluruh peminjaman barang inventaris
        </p>
    </div>
    {{-- Tombol untuk semua role --}}
    <a href="{{ route('borrowings.create') }}"
       style="background:linear-gradient(135deg,#6366f1,#a855f7);border:none;color:#fff;padding:11px 22px;border-radius:11px;font-size:13px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:8px;box-shadow:0 4px 20px rgba(99,102,241,0.45);">
        <i class="bi bi-plus-lg"></i>
        {{ auth()->user()->role === 'admin' ? 'Catat Peminjaman' : 'Pinjam Barang' }}
    </a>
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div style="background:linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#a855f7 100%);border-radius:16px;padding:22px 24px;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(99,102,241,0.45);border:1px solid rgba(255,255,255,0.1);">
            <i class="bi bi-box-arrow-up-right" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:3rem;opacity:0.12;"></i>
            <div style="font-size:11px;font-weight:700;opacity:0.8;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Total Peminjaman</div>
            <div style="font-size:2.5rem;font-weight:900;line-height:1;">{{ $borrowings->total() }}</div>
            <div style="font-size:11px;opacity:0.6;margin-top:4px;">Semua data peminjaman</div>
        </div>
    </div>
    <div class="col-md-4">
        <div style="background:linear-gradient(135deg,#f59e0b 0%,#ef4444 100%);border-radius:16px;padding:22px 24px;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(245,158,11,0.45);border:1px solid rgba(255,255,255,0.1);">
            <i class="bi bi-clock" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:3rem;opacity:0.12;"></i>
            <div style="font-size:11px;font-weight:700;opacity:0.8;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Sedang Dipinjam</div>
            <div style="font-size:2.5rem;font-weight:900;line-height:1;">{{ $borrowings->getCollection()->where('status','dipinjam')->count() }}</div>
            <div style="font-size:11px;opacity:0.6;margin-top:4px;">Belum dikembalikan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div style="background:linear-gradient(135deg,#10b981 0%,#06b6d4 100%);border-radius:16px;padding:22px 24px;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 32px rgba(16,185,129,0.45);border:1px solid rgba(255,255,255,0.1);">
            <i class="bi bi-check-circle" style="position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:3rem;opacity:0.12;"></i>
            <div style="font-size:11px;font-weight:700;opacity:0.8;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Dikembalikan</div>
            <div style="font-size:2.5rem;font-weight:900;line-height:1;">{{ $borrowings->getCollection()->where('status','dikembalikan')->count() }}</div>
            <div style="font-size:11px;opacity:0.6;margin-top:4px;">Sudah kembali</div>
        </div>
    </div>
</div>

{{-- TABEL --}}
<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:18px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.06);">

    {{-- Header tabel --}}
    <div style="padding:18px 22px;border-bottom:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-list-ul" style="color:#7c3aed;"></i> Daftar Peminjaman
        </div>
        <select onchange="filterStatus(this.value)"
            style="background:#f5f3ff;border:1.5px solid #ddd6fe;color:#6d28d9;border-radius:9px;padding:7px 14px;font-size:12px;font-family:inherit;font-weight:600;cursor:pointer;">
            <option value="all">🔍 Semua Status</option>
            <option value="dipinjam">⏳ Dipinjam</option>
            <option value="dikembalikan">✓ Dikembalikan</option>
            <option value="terlambat">⚠ Terlambat</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="table mb-0" style="color:#1e293b;font-size:13.5px;">
            <thead>
                <tr>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">#</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">Peminjam</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">Barang</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">Jml</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">Tgl Pinjam</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">Jatuh Tempo</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;">Status</th>
                    <th style="background:#f8fafc;color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1px;padding:13px 18px;font-weight:700;border:none;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody id="borrowingTable">
                @forelse($borrowings as $b)
                <tr class="borrowing-row" data-status="{{ $b->status }}"
                    style="border-color:#f1f5f9;transition:background 0.2s;"
                    onmouseover="this.style.background='#f5f3ff'"
                    onmouseout="this.style.background='transparent'">

                    <td style="padding:14px 18px;border-color:#f1f5f9;color:#94a3b8;font-size:12px;">{{ $loop->iteration }}</td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;">
                        <div style="display:flex;align-items:center;gap:11px;">
                            <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6366f1,#a855f7);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:14px;flex-shrink:0;box-shadow:0 4px 12px rgba(99,102,241,0.4);">
                                {{ strtoupper(substr($b->borrower_name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:700;color:#1e293b;font-size:13.5px;">{{ $b->borrower_name }}</div>
                                <div style="font-size:11px;color:#94a3b8;">{{ $b->borrower_phone ?? 'Tidak ada no. HP' }}</div>
                            </div>
                        </div>
                    </td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;">
                        <div style="font-weight:600;color:#334155;">{{ $b->item->name ?? '-' }}</div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $b->item->code ?? '' }}</div>
                    </td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;">
                        <span style="background:#ede9fe;color:#6d28d9;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid #ddd6fe;">
                            {{ $b->quantity }}
                        </span>
                    </td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;color:#475569;font-size:13px;">
                        {{ $b->borrow_date->format('d/m/Y') }}
                    </td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;">
                        @php $isLate = now()->gt($b->due_date) && $b->status === 'dipinjam'; @endphp
                        <span style="color:{{ $isLate ? '#dc2626' : '#475569' }};font-size:13px;font-weight:{{ $isLate ? '700' : '400' }};">
                            {{ $b->due_date->format('d/m/Y') }}
                        </span>
                        @if($isLate)
                            <div style="font-size:10px;color:#dc2626;font-weight:600;margin-top:2px;">
                                ⚠ Terlambat {{ now()->diffInDays($b->due_date) }} hari
                            </div>
                        @endif
                    </td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;">
                        @if($b->status == 'dikembalikan')
                            <span style="background:#d1fae5;color:#047857;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid #a7f3d0;white-space:nowrap;">
                                ✓ Dikembalikan
                            </span>
                        @elseif($b->status == 'terlambat')
                            <span style="background:#fee2e2;color:#b91c1c;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid #fecaca;white-space:nowrap;">
                                ⚠ Terlambat
                            </span>
                        @else
                            <span style="background:#fef3c7;color:#b45309;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid #fde68a;white-space:nowrap;">
                                ⏳ Dipinjam
                            </span>
                        @endif
                    </td>

                    <td style="padding:14px 18px;border-color:#f1f5f9;text-align:center;">
                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('borrowings.destroy', $b) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Hapus data peminjaman ini?')">
                                @csrf @method('DELETE')
                                <button style="background:#fee2e2;border:1px solid #fecaca;color:#dc2626;padding:7px 13px;border-radius:9px;cursor:pointer;font-size:13px;transition:all 0.2s;"
                                    onmouseover="this.style.background='#fecaca'"
                                    onmouseout="this.style.background='#fee2e2'"
                                    title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        @else
                            <span style="color:#cbd5e1;font-size:12px;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding:70px 20px;text-align:center;border:none;">
                        <i class="bi bi-inbox" style="font-size:3.5rem;color:#e2e8f0;display:block;margin-bottom:14px;"></i>
                        <div style="color:#94a3b8;font-size:14px;font-weight:600;margin-bottom:16px;">Belum Ada Peminjaman</div>
                        <a href="{{ route('borrowings.create') }}"
                           style="background:linear-gradient(135deg,#6366f1,#a855f7);color:#fff;padding:10px 24px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;box-shadow:0 4px 15px rgba(99,102,241,0.4);">
                            + {{ auth()->user()->role === 'admin' ? 'Catat Peminjaman' : 'Pinjam Barang' }}
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($borrowings->hasPages())
        <div style="padding:16px 22px;border-top:1px solid #e2e8f0;">
            {{ $borrowings->links() }}
        </div>
    @endif
</div>

<script>
function filterStatus(val) {
    document.querySelectorAll('.borrowing-row').forEach(row => {
        row.style.display = (val === 'all' || row.dataset.status === val) ? '' : 'none';
    });
}
</script>
@endsection