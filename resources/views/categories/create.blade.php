@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-plus-circle text-primary"></i> Tambah Kategori Baru</h1>
    <p class="text-muted mb-0">Buat kategori untuk mengorganisir koleksi buku</p>
</div>

<div class="form-premium">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-12">
                <label class="form-label">
                    <i class="bi bi-folder text-primary me-1"></i> Nama Kategori *
                </label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Fiksi, Non-Fiksi, Teknologi...">
            </div>
            <div class="col-12">
                <label class="form-label">
                    <i class="bi bi-file-text text-primary me-1"></i> Deskripsi
                </label>
                <textarea name="description" class="form-control" rows="4" placeholder="Tulis deskripsi kategori...">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-submit-premium">
                <i class="bi bi-check-circle me-2"></i> Simpan Kategori
            </button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2" style="border-radius: 12px; padding: 14px 25px;">
                <i class="bi bi-x-circle me-2"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection