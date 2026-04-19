<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Pengeluaran;
use App\Models\PurchaseOrder;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang        = Barang::count();
        $stokMenipis        = Barang::whereColumn('stok', '<=', 'stok_minimum')->get();
        $totalPeminjaman    = Peminjaman::where('status', 'dipinjam')->count();
        $pendingApproval    = Peminjaman::where('status', 'pending')->count();
        $userMenunggu       = User::where('is_approved', false)->count();

        // Barang masuk bulan ini = dari PO yang received bulan ini (jumlah item)
        $incomingBulanIni = PurchaseOrder::where('status', 'received')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->with('items')
            ->get()
            ->sum(fn($po) => $po->items->sum('jumlah'));

        $pengeluaranBulanIni = Pengeluaran::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');

        // ── Finansial: Nilai PO ──────────────────────────────────────────────
        $totalNilaiPO       = PurchaseOrder::where('status', 'received')->sum('total');
        $nilaiPOBulanIni    = PurchaseOrder::where('status', 'received')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total');
        $nilaiPOOutstanding = PurchaseOrder::whereIn('status', ['draft', 'approved'])->sum('total');

        // ── Recent activity feed ─────────────────────────────────────────────
        $aktivitasTerbaru = collect()
            ->merge(
                PurchaseOrder::with('supplier')->where('status', 'received')
                    ->latest('updated_at')->take(5)->get()
                    ->map(fn($po) => [
                        'type'    => 'incoming',
                        'label'   => 'PO Diterima: ' . $po->kode . ' (' . $po->supplier->nama . ')',
                        'jumlah'  => '+' . $po->items->sum('jumlah') . ' item',
                        'tanggal' => $po->updated_at,
                    ])
            )
            ->merge(
                Pengeluaran::with('barang')->latest()->take(5)->get()
                    ->map(fn($p) => [
                        'type'    => 'pengeluaran',
                        'label'   => 'Pengeluaran: ' . $p->barang->nama,
                        'jumlah'  => '-' . $p->jumlah,
                        'tanggal' => $p->created_at,
                    ])
            )
            ->merge(
                PurchaseOrder::with('supplier')->whereIn('status', ['draft', 'approved'])
                    ->latest()->take(3)->get()
                    ->map(fn($po) => [
                        'type'    => 'po',
                        'label'   => 'PO Baru: ' . $po->kode . ' — Rp ' . number_format($po->total, 0, ',', '.'),
                        'jumlah'  => ucfirst($po->status),
                        'tanggal' => $po->created_at,
                    ])
            )
            ->sortByDesc('tanggal')
            ->take(8);

        // ── Chart: 6-month PO received vs pengeluaran (unit) ────────────────
        $chartLabels   = [];
        $chartIncoming = [];
        $chartOutgoing = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chartLabels[] = $m->format('M Y');

            // PO received bulan itu — total unit item
            $poReceived = PurchaseOrder::where('status', 'received')
                ->whereMonth('updated_at', $m->month)
                ->whereYear('updated_at', $m->year)
                ->with('items')
                ->get();
            $chartIncoming[] = $poReceived->sum(fn($po) => $po->items->sum('jumlah'));

            $chartOutgoing[] = (int) Pengeluaran::whereMonth('tanggal', $m->month)
                ->whereYear('tanggal', $m->year)->sum('jumlah');
        }

        // ── Chart: PO spending 6 months ─────────────────────────────────────
        $chartPoLabels   = [];
        $chartPoSpending = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $chartPoLabels[]   = $m->format('M Y');
            $chartPoSpending[] = (float) PurchaseOrder::where('status', 'received')
                ->whereMonth('updated_at', $m->month)
                ->whereYear('updated_at', $m->year)
                ->sum('total');
        }

        // ── Chart: stock distribution by category ───────────────────────────
        $categoryChart = Barang::with('kategori')
            ->selectRaw('kategori_id, SUM(stok) as total_stok')
            ->groupBy('kategori_id')
            ->get()
            ->map(fn($b) => [
                'label' => $b->kategori->nama ?? 'Lainnya',
                'value' => (int) $b->total_stok,
            ]);

        return view('dashboard', compact(
            'totalBarang',
            'stokMenipis',
            'totalPeminjaman',
            'pendingApproval',
            'userMenunggu',
            'incomingBulanIni',
            'pengeluaranBulanIni',
            'totalNilaiPO',
            'nilaiPOBulanIni',
            'nilaiPOOutstanding',
            'aktivitasTerbaru',
            'chartLabels',
            'chartIncoming',
            'chartOutgoing',
            'chartPoLabels',
            'chartPoSpending',
            'categoryChart',
        ));
    }
}