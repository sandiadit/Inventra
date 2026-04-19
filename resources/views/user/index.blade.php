@extends('layouts.app')
@section('title', 'Manajemen User')

@section('content')
<div class="card card-top-accent">
    <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0" style="color:#111827">Semua Akun Pengguna</h6>
            <div class="text-muted small">Kelola role dan status akses user sistem</div>
        </div>
        @if(!empty($globalPendingUsers) && $globalPendingUsers > 0)
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-hourglass-split me-1"></i>{{ $globalPendingUsers }} menunggu persetujuan
            </span>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th style="width:200px">Role</th>
                        <th class="text-center">Status Akun</th>
                        <th class="text-center pe-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="{{ !$user->is_approved ? 'table-warning bg-warning bg-opacity-10' : '' }}">
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width:36px;height:36px;font-size:.85rem;background:linear-gradient(135deg,var(--accent),var(--primary));flex-shrink:0">
                                        {{ strtoupper(substr($user->name,0,1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">{{ $user->name }}</div>
                                        <div class="text-muted" style="font-size:.72rem">Bergabung {{ $user->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="small text-muted">{{ $user->email }}</td>
                            <td>
                                <form action="{{ route('users.updateRole', $user) }}" method="POST" class="d-flex gap-2 align-items-center">
                                    @csrf @method('PATCH')
                                    <select name="role" class="form-select form-select-sm" style="min-width:110px"
                                        {{ !$user->is_approved ? 'disabled' : '' }}>
                                        <option value="staff"  {{ $user->role === 'staff'  ? 'selected' : '' }}>Staff</option>
                                        <option value="admin"  {{ $user->role === 'admin'  ? 'selected' : '' }}>Admin</option>
                                        <option value="viewer" {{ $user->role === 'viewer' ? 'selected' : '' }}>Viewer</option>
                                    </select>
                                    @if($user->is_approved)
                                        <button class="btn btn-sm btn-outline-secondary px-2" title="Simpan Role" type="submit">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="text-center">
                                @if($user->is_approved)
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="bi bi-shield-check me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                        <i class="bi bi-hourglass-split me-1"></i>Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex gap-2 justify-content-center">
                                    @if(!$user->is_approved)
                                        {{-- APPROVE --}}
                                        <form action="{{ route('users.approve', $user) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-success btn-sm rounded-pill px-3" title="Setujui akun ini">
                                                <i class="bi bi-person-check me-1"></i>Approve
                                            </button>
                                        </form>
                                    @else
                                        {{-- NONAKTIFKAN --}}
                                        <form action="{{ route('users.reject', $user) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-outline-warning btn-sm rounded-pill px-3"
                                                    onclick="return confirm('Nonaktifkan akun {{ addslashes($user->name) }}?')"
                                                    title="Nonaktifkan akun">
                                                <i class="bi bi-person-slash me-1"></i>Nonaktifkan
                                            </button>
                                        </form>
                                    @endif

                                    {{-- HAPUS --}}
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2"
                                        title="Hapus akun"
                                        data-url="{{ route('users.destroy', $user) }}"
                                        data-name="{{ $user->name }}"
                                        onclick="confirmDelete(this.dataset.url, this.dataset.name)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-people fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                <div class="fw-semibold text-muted">Belum ada pengguna lain terdaftar</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
        <div class="small text-muted">
            Menampilkan {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
        </div>
        {{ $users->links() }}
    </div>
</div>
@endsection