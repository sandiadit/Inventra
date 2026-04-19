<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Incoming;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IncomingController extends Controller
{
    public function index(Request $request)
    {
        $query = Incoming::with('barang', 'user')->latest();

        if ($dari = $request->get('dari')) {
            $query->whereDate('tanggal', '>=', $dari);
        }
        if ($sampai = $request->get('sampai')) {
            $query->whereDate('tanggal', '<=', $sampai);
        }

        $incomings = $query->paginate(10)->withQueryString();
        return view('incoming.index', compact('incomings'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama')->get();
        return view('incoming.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'  => 'required|exists:barangs,id',
            'jumlah'     => 'required|integer|min:1',
            'sumber'     => 'nullable|string|max:200',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            Incoming::create([
                'barang_id'  => $request->barang_id,
                'user_id'    => Auth::id(),
                'jumlah'     => $request->jumlah,
                'sumber'     => $request->sumber,
                'tanggal'    => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);
            Barang::find($request->barang_id)->increment('stok', $request->jumlah);
        });

        return redirect()->route('incoming.index')
            ->with('success', 'Barang masuk berhasil dicatat, stok telah diperbarui.');
    }

    public function destroy(Incoming $incoming)
    {
        $nama = $incoming->barang->nama;
        DB::transaction(function () use ($incoming) {
            Barang::find($incoming->barang_id)->decrement('stok', $incoming->jumlah);
            $incoming->delete();
        });

        return redirect()->route('incoming.index')
            ->with('success', "Transaksi masuk barang \"{$nama}\" berhasil dibatalkan.");
    }
}