@extends('layouts.app')
@section('title', 'Laporan Barang')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-file-pdf text-primary"></i> Laporan Data Barang</h1>
        <p class="text-muted mb-0">Rekapitulasi seluruh barang inventaris perpustakaan</p>
    </div>
    <a href="{{ route('reports.items.pdf') }}" class="btn btn-add-premium" style="background: linear-gradient(135deg, #ff6b6b, #ee5a6f);">
        <i class="bi bi-download me-2"></i>Export PDF
    </a>
</div>

<div class="premium-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table premium-table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Kondisi</th>
                        <th class="text-center">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book->code ?? '-' }}</td>
                        <td><strong>{{ $book->name }}</strong></td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->unit ?? '-' }}</td>
                        <td>{{ $book->condition ?? '-' }}</td>
                        <td class="text-center">{{ $book->stock }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data barang</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
