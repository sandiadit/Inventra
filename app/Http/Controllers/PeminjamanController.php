<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $query = Peminjaman::with('barang', 'user')->latest();

        // Staff hanya lihat milik sendiri
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $peminjamans = $query->paginate(10);
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->orderBy('nama')->get();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (' . $barang->stok . ')'])->withInput();
        }

        Peminjaman::create([
            'barang_id' => $request->barang_id,
            'user_id' => Auth::id(),
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'keperluan' => $request->keperluan,
            'status' => 'pending',
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Permintaan peminjaman berhasil diajukan, menunggu persetujuan admin.');
    }

    // Admin approve
    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman berstatus pending yang bisa diapprove.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update(['status' => 'dipinjam']);
            Barang::find($peminjaman->barang_id)->decrement('stok', $peminjaman->jumlah);
        });

        return back()->with('success', 'Peminjaman disetujui.');
    }

    // Admin reject
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman berstatus pending yang bisa direject.');
        }

        $peminjaman->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    // Proses pengembalian
    public function kembali(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Hanya peminjaman berstatus dipinjam yang bisa dikembalikan.');
        }

        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_kembali_aktual' => now()->toDateString(),
            ]);
            Barang::find($peminjaman->barang_id)->increment('stok', $peminjaman->jumlah);
        });

        return back()->with('success', 'Barang berhasil dikembalikan, stok bertambah kembali.');
    }
}