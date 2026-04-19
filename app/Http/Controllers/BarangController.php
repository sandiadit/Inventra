<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Satuan;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori', 'satuan');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($kategoriFilter = $request->get('kategori_id')) {
            $query->where('kategori_id', $kategoriFilter);
        }

        $barangs = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama')->get();

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $satuans = Satuan::all();
        $kode = 'BRG-' . str_pad(Barang::count() + 1, 4, '0', STR_PAD_LEFT);
        return view('barang.create', compact('kategoris', 'satuans', 'kode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:barangs,kode',
            'nama' => 'required|string|max:200',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan_id' => 'required|exists:satuans,id',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'lokasi' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load('kategori', 'satuan', 'suppliers');
        $suppliers = \App\Models\Supplier::orderBy('nama')->get();
        $riwayatMasuk = $barang->incomings()->with('user')->latest()->get();
        $riwayatKeluar = $barang->pengeluarans()->with('user')->latest()->get();
        $riwayatPinjam = $barang->peminjamans()->with('user')->latest()->get();

        return view('barang.show', compact('barang', 'suppliers', 'riwayatMasuk', 'riwayatKeluar', 'riwayatPinjam'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        $satuans = Satuan::all();
        return view('barang.edit', compact('barang', 'kategoris', 'satuans'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode' => 'required|unique:barangs,kode,' . $barang->id,
            'nama' => 'required|string|max:200',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan_id' => 'required|exists:satuans,id',
            'stok_minimum' => 'required|integer|min:0',
            'lokasi' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $barang->update($request->except('stok'));

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')
            ->with('success', 'Barang "' . $barang->nama . '" berhasil dihapus.');
    }
}