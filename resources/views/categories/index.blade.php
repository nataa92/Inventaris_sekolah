@extends('layouts.app')
@section('title', 'Daftar Kategori')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-tags text-primary"></i> Daftar Kategori</h1>
        <p class="text-muted mb-0">Kelola kategori buku perpustakaan</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('categories.create') }}" class="btn btn-add-premium"><i class="bi bi-plus-lg me-2"></i>Tambah Kategori</a>
    @endif
</div>
<div class="premium-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table premium-table mb-0">
                <thead><tr><th width="50">#</th><th>Nama Kategori</th><th>Deskripsi</th><th class="text-center">Jumlah Buku</th><th width="180" class="text-center">Aksi</th></tr></thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->description ?? '-' }}</td>
                        <td class="text-center"><span class="badge badge-premium badge-success-premium">{{ $category->items_count ?? 0 }}</span></td>
                        <td class="text-center">
                            @if(auth()->user()->role === 'admin')
                                <div class="btn-group">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-premium btn-edit btn-sm"><i class="bi bi-pencil-fill"></i></a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="btn btn-premium btn-delete btn-sm"><i class="bi bi-trash-fill"></i></button></form>
                                </div>
                            @else
                                <span class="badge badge-premium" style="background:rgba(102,126,234,0.1);color:#667eea;"><i class="bi bi-eye-fill me-1"></i>Read Only</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5"><div class="empty-state"><i class="bi bi-tags"></i><h4>Belum Ada Kategori</h4></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
