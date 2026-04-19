@extends('layouts.app')
@section('title', 'Laporan Bulanan')

@section('page-actions')
    <a href="{{ route('laporan.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
       target="_blank"
       class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-printer"></i> Cetak / Export PDF
    </a>
@endsection

@section('styles')
<style>
.section-title {
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-weight: 700;
    color: #6b7280;
    padding: .75rem 1.25rem;
    background: #f1f5f9;
    border-bottom: 1px solid #e5e7eb;
}
.summary-badge {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    padding: .35rem .85rem;
    border-radius: 999px;
    font-size: .78rem;
    font-weight: 600;
}
</style>
@endsection

@section('content')

{{-- ── Filter ─────────────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Bulan</label>
                <select name="bulan" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
            </div>
            <div class="col-auto ms-auto text-end d-none d-md-block">
                <div class="small text-muted">Periode</div>
                <div class="fw-bold" style="color:#111827">
                    {{ \Carbon\Carbon::create($tahun, $bulan, 1)->format('F Y') }}
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── Summary Cards ────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card h-100" style="border-top: 3px solid #4f46e5">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Unit Masuk (via PO)</div>
                <div class="fs-4 fw-bold text-primary">{{ $totalUnitMasuk }}</div>
                <div class="text-muted" style="font-size:.72rem">{{ $poReceived->count() }} PO diterima</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100" style="border-top: 3px solid #ef4444">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Barang Keluar</div>
                <div class="fs-4 fw-bold text-danger">{{ $totalUnitKeluar }}</div>
                <div class="text-muted" style="font-size:.72rem">{{ $pengeluarans->count() }} transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100" style="border-top: 3px solid #f59e0b">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Peminjaman</div>
                <div class="fs-4 fw-bold text-warning">{{ $totalUnitDipinjam }}</div>
                <div class="text-muted" style="font-size:.72rem">
                    {{ $peminjamans->count() }} permintaan
                    @if($overdueCount > 0)
                        · <span class="text-danger">{{ $overdueCount }} terlambat</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100" style="border-top: 3px solid #10b981">
            <div class="card-body text-center py-3">
                <div class="text-muted small">Nilai PO (Received)</div>
                <div class="fw-bold text-success" style="font-size:1.1rem">
                    Rp {{ number_format($totalNilaiPO, 0, ',', '.') }}
                </div>
                <div class="text-muted" style="font-size:.72rem">{{ $purchaseOrders->count() }} PO dibuat</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Section 1: Purchase Orders ───────────────────────────────── --}}
<div class="card card-top-accent mb-4">
    <div class="section-title">
        <i class="bi bi-cart-check me-2"></i>Purchase Order Bulan Ini
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Kode PO</th>
                        <th>Supplier</th>
                        <th>Tanggal Order</th>
                        <th class="text-center">Status</th>
                        <th class="text-end pe-4">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseOrders as $po)
                    @php
                        $poStatusMap = [
                            'draft'     => ['bg-secondary', 'Draft'],
                            'approved'  => ['bg-primary',   'Approved'],
                            'received'  => ['bg-success',   'Diterima'],
                            'cancelled' => ['bg-danger',    'Dibatalkan'],
                        ];
                        [$badgeBg, $badgeLabel] = $poStatusMap[$po->status] ?? ['bg-secondary', $po->status];
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $po->kode }}</span></td>
                        <td class="small">{{ $po->supplier->nama }}</td>
                        <td class="small">{{ \Carbon\Carbon::parse($po->tanggal_order)->format('d M Y') }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill {{ $badgeBg }} px-3">{{ $badgeLabel }}</span>
                        </td>
                        <td class="text-end pe-4 fw-semibold small">
                            Rp {{ number_format($po->total, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada Purchase Order pada periode ini</td></tr>
                    @endforelse
                    @if($purchaseOrders->count())
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="ps-4 text-end">Total Nilai PO:</td>
                        <td class="text-end pe-4 text-success">Rp {{ number_format($totalNilaiPOAll, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── Section 2: Detail Item PO Diterima ───────────────────────── --}}
<div class="card card-top-accent mb-4">
    <div class="section-title">
        <i class="bi bi-box-arrow-in-down me-2"></i>Detail Barang Diterima (dari PO)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Kode PO</th>
                        <th>Supplier</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th class="text-center">Jumlah</th>
                        <th>Satuan</th>
                        <th class="text-end pe-4">Harga Satuan</th>
                        <th class="text-end pe-4">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $rowNo = 1; @endphp
                    @forelse($poReceived as $po)
                        @foreach($po->items as $item)
                        <tr>
                            <td class="ps-4 text-muted">{{ $rowNo++ }}</td>
                            <td><span class="badge bg-light text-dark border font-monospace small">{{ $po->kode }}</span></td>
                            <td class="small text-muted">{{ $po->supplier->nama }}</td>
                            <td class="fw-medium small">{{ $item->barang->nama }}</td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary border">{{ $item->barang->kategori->nama ?? '-' }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-success rounded-pill px-3">+{{ $item->jumlah }}</span>
                            </td>
                            <td class="small text-muted">{{ $item->barang->satuan->nama ?? '-' }}</td>
                            <td class="text-end pe-4 small">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end pe-4 fw-semibold small">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada barang diterima via PO pada periode ini</td></tr>
                    @endforelse
                    @if($totalUnitMasuk > 0)
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="ps-4 text-end">Total:</td>
                        <td class="text-center text-success">{{ $totalUnitMasuk }} unit</td>
                        <td colspan="2" class="text-end">Total Nilai:</td>
                        <td class="text-end pe-4 text-success">Rp {{ number_format($totalNilaiPO, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── Section 3: Pengeluaran ───────────────────────────────────── --}}
<div class="card card-top-accent mb-4">
    <div class="section-title d-flex justify-content-between align-items-center">
        <span><i class="bi bi-box-arrow-up me-2"></i>Pengeluaran Barang</span>
        <div class="d-flex gap-2">
            @foreach($pengeluaranPerAlasan as $alasan => $count)
                @php
                    $alasanLabel = ['habis_pakai'=>'Habis Pakai','rusak'=>'Rusak','hilang'=>'Hilang','lainnya'=>'Lainnya'];
                    $alasanBg   = ['habis_pakai'=>'bg-secondary','rusak'=>'bg-warning text-dark','hilang'=>'bg-dark','lainnya'=>'bg-info text-dark'];
                @endphp
                <span class="badge rounded-pill {{ $alasanBg[$alasan] ?? 'bg-secondary' }}">
                    {{ $alasanLabel[$alasan] ?? $alasan }}: {{ $count }}
                </span>
            @endforeach
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Penerima</th>
                        <th>Departemen</th>
                        <th class="text-center">Jumlah</th>
                        <th>Alasan</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengeluarans as $peng)
                    @php
                        $alasanMap = [
                            'habis_pakai' => ['Habis Pakai','bg-secondary'],
                            'rusak'       => ['Kondisi Rusak','bg-warning text-dark'],
                            'hilang'      => ['Hilang','bg-dark'],
                            'lainnya'     => ['Lainnya','bg-info text-dark'],
                        ];
                        [$al, $abg] = $alasanMap[$peng->alasan] ?? [$peng->alasan, 'bg-secondary'];
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                        <td class="small">{{ \Carbon\Carbon::parse($peng->tanggal)->format('d M Y') }}</td>
                        <td class="fw-medium small">{{ $peng->barang->nama }}</td>
                        <td class="small">{{ $peng->penerima ?? '—' }}</td>
                        <td class="small text-muted">{{ $peng->departemen ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge bg-danger rounded-pill px-3">-{{ $peng->jumlah }}</span>
                        </td>
                        <td><span class="badge rounded-pill {{ $abg }}">{{ $al }}</span></td>
                        <td class="small text-muted">{{ $peng->user->name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada pengeluaran pada periode ini</td></tr>
                    @endforelse
                    @if($pengeluarans->count())
                    <tr class="table-light fw-bold">
                        <td colspan="5" class="ps-4 text-end">Total:</td>
                        <td class="text-center text-danger">{{ $totalUnitKeluar }} unit</td>
                        <td colspan="2"></td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── Section 4: Peminjaman ────────────────────────────────────── --}}
<div class="card card-top-accent mb-4">
    <div class="section-title">
        <i class="bi bi-arrow-left-right me-2"></i>Peminjaman
        @if($overdueCount > 0)
            <span class="badge bg-danger ms-2">{{ $overdueCount }} terlambat</span>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-green-header">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th class="text-center">Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tgl Kembali</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $statusMap = [
                            'pending'      => ['bg-warning text-dark','Pending'],
                            'dipinjam'     => ['bg-primary','Dipinjam'],
                            'dikembalikan' => ['bg-success','Dikembalikan'],
                            'rejected'     => ['bg-danger','Ditolak'],
                        ];
                    @endphp
                    @forelse($peminjamans as $pem)
                    @php
                        $isOverdue = $pem->status === 'dipinjam' && \Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->isPast();
                        [$sbg, $slabel] = $statusMap[$pem->status] ?? ['bg-secondary', $pem->status];
                    @endphp
                    <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                        <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                        <td class="small fw-medium">{{ $pem->user->name }}</td>
                        <td class="small">{{ $pem->barang->nama }}</td>
                        <td class="text-center"><span class="badge bg-light text-dark border">{{ $pem->jumlah }}</span></td>
                        <td class="small">{{ \Carbon\Carbon::parse($pem->tanggal_pinjam)->format('d M Y') }}</td>
                        <td class="small {{ $isOverdue ? 'text-danger fw-bold' : '' }}">
                            {{ \Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->format('d M Y') }}
                            @if($isOverdue) <i class="bi bi-alarm ms-1"></i> @endif
                        </td>
                        <td class="small text-muted">
                            {{ $pem->tanggal_kembali_aktual ? \Carbon\Carbon::parse($pem->tanggal_kembali_aktual)->format('d M Y') : '—' }}
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill {{ $sbg }} px-3">{{ $slabel }}</span>
                            @if($isOverdue)
                                <div><span class="badge bg-danger mt-1" style="font-size:.62rem">TERLAMBAT</span></div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada peminjaman pada periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
