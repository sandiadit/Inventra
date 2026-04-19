@extends('layouts.app')
@section('title', 'Layanan Peminjaman')

@section('page-actions')
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-cart-plus"></i> Ajukan Peminjaman
    </a>
@endsection

@section('content')
<div class="card card-top-accent">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th class="text-center">Jml</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $statusMap = [
                            'pending'       => ['bg' => 'bg-warning text-dark', 'icon' => 'bi-hourglass-split',    'label' => 'Pending'],
                            'dipinjam'      => ['bg' => 'bg-primary',           'icon' => 'bi-arrow-left-right',   'label' => 'Dipinjam'],
                            'dikembalikan'  => ['bg' => 'bg-success',           'icon' => 'bi-check2-all',          'label' => 'Dikembalikan'],
                            'rejected'      => ['bg' => 'bg-danger',            'icon' => 'bi-x-circle',           'label' => 'Ditolak'],
                        ];
                    @endphp

                    @forelse($peminjamans as $p)
                        @php
                            $isOverdue = $p->status === 'dipinjam'
                                && \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->isPast();
                        @endphp
                        <tr class="{{ $isOverdue ? 'table-row-overdue' : '' }}">
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-secondary bg-opacity-15 d-flex align-items-center justify-content-center fw-bold" style="width:30px;height:30px;font-size:.78rem">
                                        {{ strtoupper(substr($p->user->name,0,1)) }}
                                    </div>
                                    <div>
                                        <div class="small fw-medium">{{ $p->user->name }}</div>
                                        @if($p->keperluan)
                                            <div class="text-muted" style="font-size:.72rem">{{ Str::limit($p->keperluan, 30) }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium small">{{ $p->barang->nama }}</td>
                            <td class="text-center">
                                <span class="badge border text-dark bg-light">{{ $p->jumlah }}</span>
                            </td>
                            <td class="small">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                            <td class="small">
                                @if($isOverdue)
                                    <span class="text-danger fw-bold">
                                        <i class="bi bi-alarm me-1"></i>{{ \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->format('d M Y') }}
                                    </span>
                                    <div class="text-danger" style="font-size:.72rem">
                                        Terlambat {{ \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->diffForHumans() }}
                                    </div>
                                @else
                                    {{ \Carbon\Carbon::parse($p->tanggal_kembali_rencana)->format('d M Y') }}
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill {{ $statusMap[$p->status]['bg'] }} px-3 py-2">
                                    <i class="bi {{ $statusMap[$p->status]['icon'] }} me-1"></i>
                                    {{ $statusMap[$p->status]['label'] }}
                                </span>
                                @if($isOverdue)
                                    <div><span class="badge bg-danger bg-opacity-75 mt-1" style="font-size:.65rem">TERLAMBAT</span></div>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                @if(Auth::user()->role === 'admin' && $p->status === 'pending')
                                    <div class="btn-group btn-group-sm">
                                        <form action="{{ route('peminjaman.approve', $p) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-success" title="Setujui Peminjaman">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $p->id }}" title="Tolak Peminjaman">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    {{-- Reject Modal --}}
                                    <div class="modal fade text-start" id="rejectModal{{ $p->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <form action="{{ route('peminjaman.reject', $p) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <div class="modal-header border-0">
                                                        <div class="bg-danger bg-opacity-10 rounded-circle p-2 me-3">
                                                            <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold mb-0">Tolak Peminjaman</h6>
                                                            <p class="small text-muted mb-0">{{ $p->barang->nama }} · {{ $p->user->name }}</p>
                                                        </div>
                                                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body py-2">
                                                        <label class="form-label small fw-semibold text-muted">Alasan Penolakan (opsional)</label>
                                                        <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Misal: Stok tidak tersedia, barang sedang dalam perbaikan..."></textarea>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak Permintaan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                @elseif(Auth::user()->role === 'admin' && $p->status === 'dipinjam')
                                    <form action="{{ route('peminjaman.kembali', $p) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Konfirmasi barang sudah dikembalikan dalam kondisi baik?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-outline-info btn-sm rounded-pill px-3">
                                            <i class="bi bi-box-arrow-in-down me-1"></i>Terima Kembali
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-cart-x fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                <div class="fw-semibold text-muted">Belum ada data peminjaman</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-end">
        {{ $peminjamans->links() }}
    </div>
</div>
@endsection