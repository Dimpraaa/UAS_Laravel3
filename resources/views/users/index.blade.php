@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">Manajemen Pengguna</h4>
            <p class="text-muted small m-0">Kelola akun Admin dan Kasir.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"
            style="background: #432818; border: none;">
            <i class="bi bi-person-plus-fill me-2"></i> Tambah User
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark small"><i class="bi bi-people me-1"></i> Total: {{ $users->total() }} Akun</span>
            <div style="width: 250px;">
                <form action="{{ route('users.index') }}" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="Cari nama/email..." value="{{ request('search') }}">
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold"
                                        style="width: 40px; height: 40px; background: #432818 !important;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark m-0">{{ $user->name }}</h6>
                                        <small class="text-muted" style="font-size: 11px;">Bergabung
                                            {{ $user->created_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge bg-dark text-white border border-dark px-3 py-2 rounded-pill"><i
                                            class="bi bi-shield-lock-fill me-1"></i> ADMIN</span>
                                @else
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i
                                            class="bi bi-person-badge me-1"></i> KASIR</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                        class="btn btn-sm btn-light border text-primary"><i class="bi bi-pencil-fill"></i></a>

                                    @if(auth()->id() != $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus user ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger"><i
                                                    class="bi bi-trash-fill"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection