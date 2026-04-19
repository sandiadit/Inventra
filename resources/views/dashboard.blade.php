@extends('layouts.app')
@section('title', 'Dashboard')

@section('styles')
<style>
.chart-card { min-height: 280px; }
.activity-dot {
    width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; margin-top: 5px;
}
.stat-rupiah {
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1.1;
    margin-top: .25rem;
    color: #111827;
}
</style>
@endsection

@section('content')

{{-- ── Stat Cards Row 1: Operasional ──────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-top-accent h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10">
                    <i class="bi bi-box-seam" style="color:var(--primary)"></i>
                </div>
                <div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem;letter-spacing:1px">Total Barang</div>
                    <div class="fs-3 fw-bold lh-1 mt-1" style="color:#111827">{{ $totalBarang }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10" style="border-radius:12px">
                    <i class="bi bi-exclamation-triangle fs-5 text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem;letter-spacing:1px">Stok Menipis</div>
                    <div class="fs-3 fw-bold lh-1 mt-1 text-danger">{{ $stokMenipis->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10" style="border-radius:12px">
                    <i class="bi bi-arrow-left-right fs-5 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem;letter-spacing:1px">Sedang Dipinjam</div>
                    <div class="fs-3 fw-bold lh-1 mt-1 text-warning">{{ $totalPeminjaman }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10" style="border-radius:12px">
                    <i class="bi bi-box-arrow-in-down fs-5" style="color:var(--accent)"></i>
                </div>
                <div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.72rem;letter-spacing:1px">Masuk via PO</div>
                    <div class="fs-3 fw-bold lh-1 mt-1" style="color:var(--accent)">{{ $incomingBulanIni }}</div>
                    <div class="text-muted small"><i class="bi bi-arrow-up-short"></i>{{ $pengeluaranBulanIni }} keluar</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Stat Cards Row 2: Finansial (Admin Only) ─────────────────────── --}}
@if(Auth::user()->role === 'admin')
<div class="row g-4 mb-4">
    <div class="col-6 col-md-4">
        <div class="card h-100" style="border-left: 4px solid #4f46e5;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10" style="border-radius:12px">
                    <i class="bi bi-cash-stack fs-5 text-primary"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.68rem;letter-spacing:1px">Total Pembelian (PO Received)</div>
                    <div class="stat-rupiah">Rp {{ number_format($totalNilaiPO, 0, ',', '.') }}</div>
                    <div class="text-muted" style="font-size:.72rem">Semua waktu</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card h-100" style="border-left: 4px solid #10b981;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="border-radius:12px;background:#d1fae5">
                    <i class="bi bi-calendar-check fs-5 text-success"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.68rem;letter-spacing:1px">Pembelian Bulan Ini</div>
                    <div class="stat-rupiah text-success">Rp {{ number_format($nilaiPOBulanIni, 0, ',', '.') }}</div>
                    <div class="text-muted" style="font-size:.72rem">{{ now()->format('F Y') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card h-100" style="border-left: 4px solid #f59e0b;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10" style="border-radius:12px">
                    <i class="bi bi-hourglass-split fs-5 text-warning"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size:.68rem;letter-spacing:1px">PO Outstanding</div>
                    <div class="stat-rupiah text-warning">Rp {{ number_format($nilaiPOOutstanding, 0, ',', '.') }}</div>
                    <div class="text-muted" style="font-size:.72rem">Draft + Approved belum diterima</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ── Charts Row ──────────────────────────────────────────────── --}}
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card chart-card">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-2" style="border-radius: 16px 16px 0 0">
                <h6 class="fw-bold mb-0" style="color:#111827">
                    <i class="bi bi-bar-chart-line me-2" style="color:var(--primary)"></i>Arus Barang 6 Bulan Terakhir
                </h6>
            </div>
            <div class="card-body pt-0">
                <canvas id="flowChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card chart-card">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-2" style="border-radius: 16px 16px 0 0">
                <h6 class="fw-bold mb-0" style="color:#111827">
                    <i class="bi bi-pie-chart me-2" style="color:var(--primary)"></i>Distribusi Stok
                </h6>
            </div>
            <div class="card-body pt-0 d-flex flex-column align-items-center justify-content-center">
                <canvas id="categoryChart" style="max-height:200px"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ── Chart Pengeluaran Finansial (Admin Only) ─────────────────────── --}}
@if(Auth::user()->role === 'admin')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-2" style="border-radius: 16px 16px 0 0">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:#111827">
                        <i class="bi bi-currency-dollar me-2 text-success"></i>Nilai Pembelian PO 6 Bulan Terakhir
                    </h6>
                    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-file-earmark-text me-1"></i>Lihat Laporan
                    </a>
                </div>
            </div>
            <div class="card-body pt-0">
                <canvas id="poChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ── Tables Row ──────────────────────────────────────────────── --}}
<div class="row g-4">
    {{-- Stok Menipis --}}
    <div class="col-md-6">
        <div class="card h-100 card-top-accent">
            <div class="card-header bg-white border-0 pt-4 pb-0" style="border-radius: 16px 16px 0 0">
                <h6 class="fw-bold mb-0" style="color:#111827"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Peringatan Stok Menipis</h6>
            </div>
            <div class="card-body p-0 mt-2">
                @forelse($stokMenipis as $barang)
                    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $barang->nama }}</div>
                            <div class="text-muted" style="font-size:.78rem">Min: {{ $barang->stok_minimum }} · {{ $barang->lokasi ?? 'Tanpa Lokasi' }}</div>
                        </div>
                        <span class="badge bg-danger rounded-pill px-3">{{ $barang->stok }} {{ $barang->satuan->nama }}</span>
                    </div>
                @empty
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-shield-check fs-1 text-success d-block mb-2"></i>
                        Semua stok aman!
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="col-md-6">
        <div class="card h-100 card-top-accent">
            <div class="card-header bg-white border-0 pt-4 pb-0" style="border-radius: 16px 16px 0 0">
                <h6 class="fw-bold mb-0" style="color:#111827"><i class="bi bi-clock-history me-2" style="color:var(--primary)"></i>Aktivitas Terbaru</h6>
            </div>
            <div class="card-body p-0 mt-2">
                @forelse($aktivitasTerbaru as $a)
                    <div class="d-flex align-items-start px-4 py-3 border-bottom gap-3">
                        <div class="activity-dot mt-2
                            {{ $a['type'] === 'incoming' ? 'bg-success' : ($a['type'] === 'po' ? 'bg-primary' : 'bg-danger') }}"></div>
                        <div class="flex-grow-1">
                            <div class="small fw-medium">{{ $a['label'] }}</div>
                            <div class="text-muted" style="font-size:.78rem">{{ \Carbon\Carbon::parse($a['tanggal'])->diffForHumans() }}</div>
                        </div>
                        <span class="badge rounded-pill
                            {{ $a['type']==='incoming' ? 'bg-success' : ($a['type']==='po' ? 'bg-primary' : 'bg-danger') }}">
                            {{ $a['jumlah'] }}
                        </span>
                    </div>
                @empty
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-list-task fs-1 d-block mb-2 opacity-25"></i>Belum ada aktivitas.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Admin Notification Banner --}}
    @if(Auth::user()->role === 'admin' && ($pendingApproval > 0 || $userMenunggu > 0))
    <div class="col-12">
        <div class="alert alert-warning border-0 shadow-sm d-flex gap-3 align-items-center rounded-3 p-4 mb-0">
            <div class="bg-warning text-dark rounded-3 p-3"><i class="bi bi-bell-fill fs-4"></i></div>
            <div>
                <h6 class="fw-bold mb-1">Perlu Perhatian Anda</h6>
                <div class="small">
                    @if($pendingApproval > 0)
                        <strong>{{ $pendingApproval }}</strong> peminjaman menunggu approval.
                        <a href="{{ route('peminjaman.index') }}" class="alert-link ms-1">Tinjau →</a>
                    @endif
                    @if($userMenunggu > 0)
                        &nbsp;|&nbsp; <strong>{{ $userMenunggu }}</strong> user baru menunggu validasi.
                        <a href="{{ route('users.index') }}" class="alert-link ms-1">Kelola →</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const primaryColor  = '#4f46e5';
const accentColor   = '#6366f1';
const dangerColor   = '#ef4444';

// ── Bar Chart: Flow 6 months ─────────────────────────────────────
new Chart(document.getElementById('flowChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [
            {
                label: 'PO Diterima (unit)',
                data: @json($chartIncoming),
                backgroundColor: 'rgba(79,70,229,.85)',
                borderRadius: 6,
            },
            {
                label: 'Pengeluaran',
                data: @json($chartOutgoing),
                backgroundColor: 'rgba(199,210,254,.7)',
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16 } } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.04)' } },
            x: { grid: { display: false } }
        }
    }
});

// ── Donut Chart: Category ─────────────────────────────────────────
@php
    $catData = $categoryChart->pluck('value')->toArray();
    $catLabels = $categoryChart->pluck('label')->toArray();
    $palette = ['#4f46e5','#6366f1','#818cf8','#a5b4fc','#c7d2fe','#3b82f6','#60a5fa','#93c5fd'];
@endphp
new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: @json($catLabels),
        datasets: [{
            data: @json($catData),
            backgroundColor: @json($palette),
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12, font: { size: 12 } } }
        }
    }
});

@if(Auth::user()->role === 'admin')
// ── Line Chart: PO Spending ────────────────────────────────────────
new Chart(document.getElementById('poChart'), {
    type: 'line',
    data: {
        labels: @json($chartPoLabels),
        datasets: [{
            label: 'Nilai PO Diterima (Rp)',
            data: @json($chartPoSpending),
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,.08)',
            borderWidth: 2.5,
            pointBackgroundColor: '#10b981',
            pointRadius: 5,
            fill: true,
            tension: 0.35,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16 } },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,.04)' },
                ticks: {
                    callback: val => 'Rp ' + (val >= 1000000 ? (val/1000000).toFixed(1)+'jt' : val.toLocaleString('id-ID'))
                }
            },
            x: { grid: { display: false } }
        }
    }
});
@endif
</script>
@endsection