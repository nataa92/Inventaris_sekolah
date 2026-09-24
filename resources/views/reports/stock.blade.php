@extends('layouts.app')
@section('title', 'Laporan Stok')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-boxes text-primary"></i> Laporan Stok Barang</h1>
        <p class="text-muted mb-0">Monitoring stok aset inventaris (diurutkan dari terendah)</p>
    </div>
    <a href="{{ route('reports.stock.pdf') }}" class="btn btn-add-premium" style="background: linear-gradient(135deg, #ff6b6b, #ee5a6f);">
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
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th class="text-center">Total Stok</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $book->name }}</strong></td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td class="text-center fw-bold">{{ $book->stock }}</td>
                        <td class="text-center">
                            @if($book->stock <= 0)
                                <span class="badge badge-premium badge-danger-premium">HABIS</span>
                            @elseif($book->stock <= 3)
                                <span class="badge badge-premium badge-warning-premium">MENIPIS</span>
                            @else
                                <span class="badge badge-premium badge-success-premium">AMAN</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data barang</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
