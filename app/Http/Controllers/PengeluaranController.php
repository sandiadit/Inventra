<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengeluaran::with('barang', 'user')->latest();

        if ($dari = $request->get('dari')) {
            $query->whereDate('tanggal', '>=', $dari);
        }
        if ($sampai = $request->get('sampai')) {
            $query->whereDate('tanggal', '<=', $sampai);
        }
        if ($alasan = $request->get('alasan')) {
            $query->where('alasan', $alasan);
        }

        $pengeluarans = $query->paginate(10)->withQueryString();
        return view('pengeluaran.index', compact('pengeluarans'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->orderBy('nama')->get();
        return view('pengeluaran.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'jumlah'     => 'required|integer|min:1',
            'alasan'     => 'required|in:habis_pakai,rusak,hilang,lainnya',
            'tanggal'    => 'required|date',
            'penerima'   => 'nullable|string|max:255',
            'departemen' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia (' . $barang->stok . ')'])->withInput();
        }

        DB::transaction(function () use ($request) {
            Pengeluaran::create([
                'barang_id'  => $request->barang_id,
                'user_id'    => Auth::id(),
                'penerima'   => $request->penerima,
                'departemen' => $request->departemen,
                'jumlah'     => $request->jumlah,
                'alasan'     => $request->alasan,
                'tanggal'    => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);

            Barang::find($request->barang_id)->decrement('stok', $request->jumlah);
        });

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Pengeluaran barang berhasil dicatat.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        DB::transaction(function () use ($pengeluaran) {
            Barang::find($pengeluaran->barang_id)->increment('stok', $pengeluaran->jumlah);
            $pengeluaran->delete();
        });

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}