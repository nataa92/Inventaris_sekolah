@extends('layouts.app')
@section('title', 'Tambah User')
@section('content')
<div class="page-header">
    <h1><i class="bi bi-person-plus-fill text-primary"></i> Tambah User Baru</h1>
</div>
<div class="form-premium">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="col-md-6">
                <label class="form-label">Role *</label>
                <select name="role" class="form-select" required>
                    <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
        </div>
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-submit-premium"><i class="bi bi-check-circle me-2"></i> Simpan User</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary ms-2" style="border-radius:12px;padding:14px 25px;"><i class="bi bi-x-circle me-2"></i> Batal</a>
        </div>
    </form>
</div>
@endsection