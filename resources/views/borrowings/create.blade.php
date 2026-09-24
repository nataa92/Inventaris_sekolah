@extends('layouts.app')
@section('title', 'Pinjam Barang')
@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1" style="color:#1e293b;">
        <i class="bi bi-box-arrow-up-right me-2" style="color:#7c3aed;"></i>Pinjam Barang
    </h4>
    <p style="color:#64748b;font-size:13px;margin:0;">Isi form di bawah untuk meminjam barang inventaris</p>
</div>

<div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:18px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.06);">
    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            {{-- Pilih Barang --}}
            <div class="col-md-12">
                <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:7px;display:block;">
                    <i class="bi bi-box me-1" style="color:#7c3aed;"></i> Barang <span style="color:#dc2626;">*</span>
                </label>
                <select name="item_id" required id="itemSelect"
                    style="width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:11px;padding:11px 14px;font-size:13.5px;font-family:inherit;transition:all 0.2s;"
                    onchange="updateStok(this)">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($items as $i)
                        <option value="{{ $i->id }}"
                            data-stok="{{ $i->availableStock() }}"
                            data-unit="{{ $i->unit }}"
                            {{ old('item_id') == $i->id ? 'selected' : '' }}>
                            {{ $i->name }} — Tersedia: {{ $i->availableStock() }} {{ $i->unit }}
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <div style="color:#dc2626;font-size:12px;margin-top:5px;">{{ $message }}</div>
                @enderror

                {{-- Info stok --}}
                <div id="stokInfo" style="display:none;margin-top:8px;padding:10px 14px;background:#f5f3ff;border:1px solid #ddd6fe;border-radius:9px;font-size:13px;color:#6d28d9;">
                    <i class="bi bi-info-circle me-1"></i>
                    Stok tersedia: <strong id="stokJumlah">0</strong> <span id="stokUnit"></span>
                </div>
            </div>

            {{-- Nama Peminjam --}}
            <div class="col-md-6">
                <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:7px;display:block;">
                    <i class="bi bi-person me-1" style="color:#7c3aed;"></i> Nama Peminjam <span style="color:#dc2626;">*</span>
                </label>
                <input type="text" name="borrower_name" value="{{ old('borrower_name') }}" required
                    placeholder="Masukkan nama lengkap..."
                    style="width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:11px;padding:11px 14px;font-size:13.5px;font-family:inherit;transition:all 0.2s;"
                    onfocus="this.style.borderColor='#818cf8';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                @error('borrower_name')
                    <div style="color:#dc2626;font-size:12px;margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>

            {{-- No Telepon --}}
            <div class="col-md-6">
                <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:7px;display:block;">
                    <i class="bi bi-telephone me-1" style="color:#7c3aed;"></i> No. Telepon
                </label>
                <input type="text" name="borrower_phone" value="{{ old('borrower_phone') }}"
                    placeholder="Contoh: 08123456789"
                    style="width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:11px;padding:11px 14px;font-size:13.5px;font-family:inherit;transition:all 0.2s;"
                    onfocus="this.style.borderColor='#818cf8';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
            </div>

            {{-- Jumlah --}}
            <div class="col-md-4">
                <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:7px;display:block;">
                    <i class="bi bi-hash me-1" style="color:#7c3aed;"></i> Jumlah <span style="color:#dc2626;">*</span>
                </label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required id="qtyInput"
                    style="width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:11px;padding:11px 14px;font-size:13.5px;font-family:inherit;transition:all 0.2s;"
                    onfocus="this.style.borderColor='#818cf8';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                @error('quantity')
                    <div style="color:#dc2626;font-size:12px;margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tanggal Pinjam --}}
            <div class="col-md-4">
                <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:7px;display:block;">
                    <i class="bi bi-calendar me-1" style="color:#7c3aed;"></i> Tanggal Pinjam <span style="color:#dc2626;">*</span>
                </label>
                <input type="date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required
                    style="width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:11px;padding:11px 14px;font-size:13.5px;font-family:inherit;transition:all 0.2s;"
                    onfocus="this.style.borderColor='#818cf8';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
            </div>

            {{-- Jatuh Tempo --}}
            <div class="col-md-4">
                <label style="font-size:13px;font-weight:600;color:#334155;margin-bottom:7px;display:block;">
                    <i class="bi bi-calendar-x me-1" style="color:#dc2626;"></i> Jatuh Tempo <span style="color:#dc2626;">*</span>
                </label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" required
                    style="width:100%;background:#f8fafc;border:1.5px solid #e2e8f0;color:#1e293b;border-radius:11px;padding:11px 14px;font-size:13.5px;font-family:inherit;transition:all 0.2s;"
                    onfocus="this.style.borderColor='#818cf8';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#f8fafc'">
                @error('due_date')
                    <div style="color:#dc2626;font-size:12px;margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>

        </div>

        {{-- Tombol --}}
        <div style="margin-top:28px;padding-top:20px;border-top:1px solid #e2e8f0;display:flex;gap:12px;">
            <button type="submit"
                style="background:linear-gradient(135deg,#6366f1,#a855f7);border:none;color:#fff;padding:11px 28px;border-radius:10px;font-size:13.5px;font-weight:700;cursor:pointer;box-shadow:0 4px 15px rgba(99,102,241,0.4);font-family:inherit;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-check-circle"></i> Simpan Peminjaman
            </button>
            <a href="{{ route('borrowings.index') }}"
                style="background:#f1f5f9;border:1px solid #e2e8f0;color:#475569;padding:11px 24px;border-radius:10px;font-size:13.5px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </div>
    </form>
</div>

<script>
function updateStok(select) {
    const opt = select.options[select.selectedIndex];
    const stok = opt.dataset.stok;
    const unit = opt.dataset.unit;
    const info = document.getElementById('stokInfo');
    const qtyInput = document.getElementById('qtyInput');

    if (select.value) {
        document.getElementById('stokJumlah').textContent = stok;
        document.getElementById('stokUnit').textContent = unit;
        info.style.display = 'block';
        qtyInput.max = stok;
    } else {
        info.style.display = 'none';
        qtyInput.max = '';
    }
}
</script>
@endsection