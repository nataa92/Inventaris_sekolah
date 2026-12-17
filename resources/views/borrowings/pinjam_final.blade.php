@extends('layouts.app')
@section('title', 'Form Peminjaman')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-cart-plus text-primary"></i> Pinjam Barang</h1>
        <p class="text-muted mb-0">Catat transaksi peminjaman barang</p>
    </div>
</div>

<div class="premium-card p-4">
    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf
        
        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Pilih Barang <span class="text-danger">*</span></label>
                <select name="item_id" class="form-select" required>
                    <option value="">-- Pilih Barang --</option>
                    {{-- Menggunakan @php agar VS Code tidak bingung dan garis kuning hilang --}}
                    @php
                        $semua_barang = \App\Models\Item::with('category')->get();
                    @endphp
                    
                    @foreach($semua_barang as $item)
                        <option value="{{ $item->id }}" {{ $item->availableStock() <= 0 ? 'disabled' : '' }}>
                            {{ $item->name }} (Stok: {{ $item->availableStock() }}) - {{ $item->category->name ?? 'Tanpa Kategori' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Jumlah Pinjam <span class="text-danger">*</span></label>
                <input type="number" name="quantity" class="form-control" value="1" min="1" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Nama Peminjam (Siswa/Guru) <span class="text-danger">*</span></label>
                <input type="text" name="borrower_name" class="form-control" placeholder="Ketik nama peminjam..." required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">No. HP Peminjam (Opsional)</label>
                <input type="text" name="borrower_phone" class="form-control" placeholder="Contoh: 08123456789">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Tanggal Jatuh Tempo <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>
        </div>

        <div class="mt-5 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4 py-2"><i class="bi bi-save me-2"></i>Simpan Peminjaman</button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary px-4 py-2">Batal</a>
        </div>
    </form>
</div>
@endsection