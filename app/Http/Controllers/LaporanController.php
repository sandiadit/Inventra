<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengeluaran;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $tahun = (int) $request->get('tahun', now()->year);

        $data = $this->getData($bulan, $tahun);

        return view('laporan.index', array_merge($data, compact('bulan', 'tahun')));
    }

    public function cetak(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $tahun = (int) $request->get('tahun', now()->year);

        $data = $this->getData($bulan, $tahun);

        return view('laporan.cetak', array_merge($data, compact('bulan', 'tahun')));
    }

    private function getData(int $bulan, int $tahun): array
    {
        // ── Purchase Orders (semua status, filter tanggal_order) ─────────────
        $purchaseOrders = PurchaseOrder::with('supplier', 'user', 'items.barang')
            ->whereMonth('tanggal_order', $bulan)
            ->whereYear('tanggal_order', $tahun)
            ->orderBy('tanggal_order')
            ->get();

        $totalNilaiPO    = $purchaseOrders->where('status', 'received')->sum('total');
        $totalNilaiPOAll = $purchaseOrders->sum('total');

        // PO received bulan ini (bisa saja diterima bulan yang sama)
        $poReceived = $purchaseOrders->where('status', 'received');
        $totalUnitMasuk = $poReceived->sum(fn($po) => $po->items->sum('jumlah'));

        // ── Pengeluaran ─────────────────────────────────────────────────────
        $pengeluarans = Pengeluaran::with('barang.kategori', 'barang.satuan', 'user')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        $totalUnitKeluar      = $pengeluarans->sum('jumlah');
        $pengeluaranPerAlasan = $pengeluarans->groupBy('alasan')->map->count();

        // ── Peminjaman ──────────────────────────────────────────────────────
        $peminjamans = Peminjaman::with('barang.kategori', 'barang.satuan', 'user')
            ->whereMonth('tanggal_pinjam', $bulan)
            ->whereYear('tanggal_pinjam', $tahun)
            ->orderBy('tanggal_pinjam')
            ->get();

        $totalUnitDipinjam = $peminjamans->sum('jumlah');
        $overdueCount = $peminjamans->filter(fn($p) =>
            $p->status === 'dipinjam' && Carbon::parse($p->tanggal_kembali_rencana)->isPast()
        )->count();

        return compact(
            'purchaseOrders', 'poReceived', 'totalNilaiPO', 'totalNilaiPOAll', 'totalUnitMasuk',
            'pengeluarans', 'totalUnitKeluar', 'pengeluaranPerAlasan',
            'peminjamans', 'totalUnitDipinjam', 'overdueCount'
        );
    }
}
