@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <h4 class="fw-bold m-0">Pengaturan Profil</h4>
                <p class="text-muted m-0">Kelola informasi akun dan keamanan.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-person-lines-fill me-2"></i>Informasi Dasar</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Role</label>
                            <input type="text" class="form-control bg-light" value="{{ ucfirst(Auth::user()->role) }}" readonly>
                        </div>
                    </div>

                    <hr class="border-dashed my-4">

                    <h6 class="fw-bold mb-3 text-danger"><i class="bi bi-shield-lock-fill me-2"></i>Ganti Password</h6>
                    <div class="alert alert-light border small text-muted">
                        <i class="bi bi-info-circle me-1"></i> Kosongkan jika tidak ingin mengganti password.
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Password Lama</label>
                            <input type="password" name="current_password" class="form-control" placeholder="Wajib diisi jika ingin ganti password baru">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('dashboard') }}" class="btn btn-light fw-bold">Batal</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4" style="background: #432818; border: none;">
                            <i class="bi bi-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection