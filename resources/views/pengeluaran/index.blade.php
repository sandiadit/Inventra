@extends('layouts.app')
@section('title', 'Transaksi Pengeluaran')

@section('page-actions')
    <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-circle"></i> Catat Pengeluaran
    </a>
@endsection

@section('content')
<div class="card card-top-accent">
    {{-- Date Filter --}}
    <div class="card-header bg-white border-bottom p-3">
        <form method="GET" action="{{ route('pengeluaran.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar-range"></i></span>
                    <input type="date" name="dari" class="form-control border-start-0 ps-0" value="{{ request('dari') }}">
                </div>
            </div>
            <div class="col-auto text-muted small">s/d</div>
            <div class="col-md-3">
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-2">
                <select name="alasan" class="form-select form-select-sm">
                    <option value="">— Semua Alasan —</option>
                    <option value="habis_pakai" {{ request('alasan')==='habis_pakai' ? 'selected':'' }}>Habis Terpakai</option>
                    <option value="rusak"       {{ request('alasan')==='rusak'       ? 'selected':'' }}>Rusak</option>
                    <option value="hilang"      {{ request('alasan')==='hilang'      ? 'selected':'' }}>Hilang</option>
                    <option value="lainnya"     {{ request('alasan')==='lainnya'     ? 'selected':'' }}>Lainnya</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary px-3"><i class="bi bi-funnel me-1"></i>Filter</button>
                @if(request('dari') || request('sampai') || request('alasan'))
                    <a href="{{ route('pengeluaran.index') }}" class="btn btn-sm btn-outline-secondary px-2" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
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
                        <th>Penerima</th>
                        <th class="text-center">Jumlah Keluar</th>
                        <th>Alasan</th>
                        <th>Dicatat Oleh</th>
                        <th>Keterangan</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $alasanMap = [
                            'habis_pakai' => ['label'=>'Habis Terpakai', 'bg'=>'bg-secondary'],
                            'rusak'       => ['label'=>'Kondisi Rusak',  'bg'=>'bg-warning text-dark'],
                            'hilang'      => ['label'=>'Dilap. Hilang',  'bg'=>'bg-dark'],
                            'lainnya'     => ['label'=>'Lainnya',        'bg'=>'bg-info text-dark'],
                        ];
                    @endphp
                    @forelse($pengeluarans as $item)
                        <tr>
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td class="small">
                                <div class="fw-medium">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}</div>
                            </td>
                            <td class="fw-medium small">{{ $item->barang->nama }}</td>
                            <td class="small">
                                @if($item->penerima)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-primary bg-opacity-15 d-flex align-items-center justify-content-center fw-bold text-primary"
                                            style="width:28px;height:28px;font-size:.7rem;flex-shrink:0">
                                            {{ strtoupper(substr($item->penerima, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="font-size:.82rem">{{ $item->penerima }}</div>
                                            @if($item->departemen)
                                                <div class="text-muted" style="font-size:.7rem">
                                                    <i class="bi bi-building me-1"></i>{{ $item->departemen }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small">— tidak dicatat</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger rounded-pill px-3">
                                    <i class="bi bi-dash me-1"></i>{{ $item->jumlah }}
                                </span>
                            </td>
                            <td>
                                @if(isset($alasanMap[$item->alasan]))
                                    <span class="badge rounded-pill {{ $alasanMap[$item->alasan]['bg'] }}">
                                        {{ $alasanMap[$item->alasan]['label'] }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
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
                                    onclick="confirmDelete('{{ route('pengeluaran.destroy', $item) }}', 'pengeluaran {{ addslashes($item->barang->nama) }} ({{ $item->jumlah }} unit)')">
                                    <i class="bi bi-trash me-1"></i>Batal
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-file-earmark-minus fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                <div class="fw-semibold text-muted">Belum ada data pengeluaran</div>
                                @if(request('dari') || request('sampai') || request('alasan'))
                                    <div class="small text-muted mt-1">Coba ubah filter</div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
        <div class="small text-muted">Total: <strong>{{ $pengeluarans->total() }}</strong> transaksi</div>
        {{ $pengeluarans->links() }}
    </div>
</div>
@endsection