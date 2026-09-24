@extends('layouts.app')
@section('title', 'Pengembalian Barang')
@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color:#1e293b;">
        <i class="bi bi-arrow-counterclockwise me-2" style="color:#059669;"></i>Pengembalian Barang
    </h4>
    <p style="color:#64748b;font-size:13px;margin:0;">Daftar barang yang sedang dipinjam dan menunggu dikembalikan</p>
</div>

<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:18px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.06);">

    <div style="padding:18px 22px;border-bottom:1px solid #e2e8f0;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-list-ul" style="color:#059669;"></i> Barang Belum Dikembalikan
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0" style="color:#1e293b;font-size:13.5px;">
            <thead>
                <tr>
                    <th class="ret-th">#</th>
                    <th class="ret-th">Peminjam</th>
                    <th class="ret-th">Barang</th>
                    <th class="ret-th">Jml</th>
                    <th class="ret-th">Tgl Pinjam</th>
                    <th class="ret-th">Jatuh Tempo</th>
                    <th class="ret-th" style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $b)
                    @php $isLate = now()->gt($b->due_date); @endphp
                    <tr>
                        <td class="ret-td" style="color:#94a3b8;font-size:12px;">{{ $loop->iteration }}</td>

                        <td class="ret-td">
                            <div style="display:flex;align-items:center;gap:11px;">
                                <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6366f1,#a855f7);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:14px;flex-shrink:0;">
                                    {{ strtoupper(substr($b->borrower_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:700;color:#1e293b;font-size:13.5px;">{{ $b->borrower_name }}</div>
                                    <div style="font-size:11px;color:#94a3b8;">Dicatat oleh: {{ $b->user->name ?? '-' }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="ret-td">
                            <div style="font-weight:600;color:#334155;">{{ $b->item->name ?? '-' }}</div>
                        </td>

                        <td class="ret-td">
                            <span style="background:#ede9fe;color:#6d28d9;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid #ddd6fe;">
                                {{ $b->quantity }}
                            </span>
                        </td>

                        <td class="ret-td" style="color:#475569;font-size:13px;">
                            {{ $b->borrow_date->format('d/m/Y') }}
                        </td>

                        <td class="ret-td">
                            <div style="color:{{ $isLate ? '#dc2626' : '#475569' }};font-size:13px;font-weight:{{ $isLate ? '700' : '400' }};">
                                {{ $b->due_date->format('d/m/Y') }}
                            </div>
                            @if($isLate)
                                <div style="font-size:11px;color:#dc2626;font-weight:700;margin-top:3px;">
                                    ⚠ Terlambat {{ now()->diffInDays($b->due_date) }} hari
                                </div>
                            @endif
                        </td>

                        <td class="ret-td" style="text-align:center;">
                            <form action="{{ route('borrowings.process-return', $b) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Konfirmasi pengembalian barang ini?')">
                                @csrf
                                <button type="submit"
                                    style="background:linear-gradient(135deg,#10b981,#059669);border:none;color:#fff;padding:9px 20px;border-radius:9px;cursor:pointer;font-size:13px;font-weight:700;font-family:inherit;display:inline-flex;align-items:center;gap:6px;">
                                    <i class="bi bi-check-circle-fill"></i> Kembalikan
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:70px 20px;text-align:center;border:none;">
                            <i class="bi bi-check2-all" style="font-size:3.5rem;color:#e2e8f0;display:block;margin-bottom:14px;"></i>
                            <div style="color:#94a3b8;font-size:14px;font-weight:600;">Tidak ada barang yang menunggu dikembalikan</div>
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

<style>
.ret-th {
    background:#f8fafc;
    color:#64748b;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:1px;
    padding:13px 18px;
    font-weight:700;
    border:none;
}
.ret-td {
    padding:14px 18px;
    border-color:#f1f5f9;
    vertical-align:middle;
}
</style>
@endsection