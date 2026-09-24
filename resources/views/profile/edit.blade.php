@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="page-header">
    <h1><i class="bi bi-person-circle text-primary"></i> Profil Saya</h1>
    <p class="text-muted mb-0">Kelola informasi akun dan keamanan Anda</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="form-premium">
            <h5 class="fw-bold mb-1"><i class="bi bi-person-badge me-2 text-primary"></i>Informasi Profil</h5>
            <p class="text-muted small mb-4">Perbarui nama dan alamat email akun Anda.</p>

            <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required autofocus>
                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <p class="small mt-2 text-warning-emphasis">
                            Alamat email Anda belum terverifikasi.
                            <button form="send-verification" class="btn btn-link p-0 small align-baseline">Kirim ulang email verifikasi.</button>
                        </p>
                        @if (session('status') === 'verification-link-sent')
                            <p class="small mt-1 text-success fw-semibold">Link verifikasi baru telah dikirim ke email Anda.</p>
                        @endif
                    @endif
                </div>

                <button type="submit" class="btn btn-submit-premium">
                    <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                </button>
                @if (session('status') === 'profile-updated')
                    <span class="text-success small ms-3"><i class="bi bi-check-circle-fill me-1"></i>Tersimpan.</span>
                @endif
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="form-premium mb-4">
            <h5 class="fw-bold mb-1"><i class="bi bi-shield-lock me-2 text-primary"></i>Ubah Password</h5>
            <p class="text-muted small mb-4">Gunakan password yang panjang dan acak agar akun tetap aman.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control" autocomplete="current-password">
                    @error('current_password', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                    @error('password', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                    @error('password_confirmation', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-submit-premium">
                    <i class="bi bi-key me-2"></i>Ubah Password
                </button>
                @if (session('status') === 'password-updated')
                    <span class="text-success small ms-3"><i class="bi bi-check-circle-fill me-1"></i>Tersimpan.</span>
                @endif
            </form>
        </div>

        <div class="form-premium" style="border:1px solid rgba(255,107,107,.25)">
            <h5 class="fw-bold mb-1 text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Hapus Akun</h5>
            <p class="text-muted small mb-4">Setelah akun dihapus, seluruh data terkait akan hilang permanen. Tindakan ini tidak bisa dibatalkan.</p>

            <button type="button" class="btn btn-premium btn-delete" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                <i class="bi bi-trash me-2"></i>Hapus Akun
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:none">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <h5 class="fw-bold mb-2">Yakin ingin menghapus akun?</h5>
                    <p class="text-muted small">Masukkan password Anda untuk mengonfirmasi penghapusan akun secara permanen.</p>
                    <input type="password" name="password" class="form-control mt-3" placeholder="Password">
                    @error('password', 'userDeletion')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-premium btn-delete">Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
