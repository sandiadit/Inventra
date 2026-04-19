@extends('layouts.app')
@section('title', 'Transaksi Barang Masuk')

@section('page-actions')
    <a href="{{ route('incoming.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-circle"></i> Catat Masuk
    </a>
@endsection

@section('content')
<div class="card card-top-accent">
    {{-- Date Filter --}}
    <div class="card-header bg-white border-bottom p-3">
        <form method="GET" action="{{ route('incoming.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar-range"></i></span>
                    <input type="date" name="dari" class="form-control border-start-0 ps-0" value="{{ request('dari') }}" title="Dari Tanggal">
                </div>
            </div>
            <div class="col-auto text-muted small">s/d</div>
            <div class="col-md-3">
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}" title="Sampai Tanggal">
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary px-3"><i class="bi bi-funnel me-1"></i>Filter</button>
                @if(request('dari') || request('sampai'))
                    <a href="{{ route('incoming.index') }}" class="btn btn-sm btn-outline-secondary px-2" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
            @if(request('dari') || request('sampai'))
                <div class="col-auto">
                    <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25 px-3 py-2">
                        Menampilkan {{ $incomings->total() }} transaksi
                    </span>
                </div>
            @endif
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Jumlah Masuk</th>
                        <th>Sumber/Pemasok</th>
                        <th>Dicatat Oleh</th>
                        <th>Keterangan</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incomings as $item)
                        <tr>
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td class="small">
                                <div class="fw-medium">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}</div>
                            </td>
                            <td class="fw-medium small">{{ $item->barang->nama }}</td>
                            <td class="text-center">
                                <span class="badge bg-success rounded-pill px-3">
                                    <i class="bi bi-plus me-1"></i>{{ $item->jumlah }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $item->sumber ?? '—' }}</td>
                            <td class="small">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-secondary bg-opacity-15 d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:.65rem;flex-shrink:0">
                                        {{ strtoupper(substr($item->user->name,0,1)) }}
                                    </div>
                                    {{ $item->user->name }}
                                </div>
                            </td>
                            <td class="small text-muted" style="max-width:180px">
                                {{ $item->keterangan ? Str::limit($item->keterangan, 40) : '—' }}
                            </td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                    onclick="confirmDelete('{{ route('incoming.destroy', $item) }}', 'transaksi masuk {{ addslashes($item->barang->nama) }} ({{ $item->jumlah }} unit)')">
                                    <i class="bi bi-trash me-1"></i>Batal
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-journal-x fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                <div class="fw-semibold text-muted">Belum ada data barang masuk</div>
                                @if(request('dari') || request('sampai'))
                                    <div class="small text-muted">Coba ubah rentang tanggal</div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
        <div class="small text-muted">Total: <strong>{{ $incomings->total() }}</strong> transaksi</div>
        {{ $incomings->links() }}
    </div>
</div>
@endsection