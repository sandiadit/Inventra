<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangSupplier;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangSupplierController extends Controller
{
    public function store(Request $request, Barang $barang)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        // Cek duplikat
        $exists = BarangSupplier::where('barang_id', $barang->id)
            ->where('supplier_id', $request->supplier_id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['supplier_id' => 'Supplier ini sudah terdaftar untuk barang ini.']);
        }

        // Kalau is_preferred, reset yang lain dulu
        if ($request->is_preferred) {
            BarangSupplier::where('barang_id', $barang->id)
                ->update(['is_preferred' => false]);
        }

        BarangSupplier::create([
            'barang_id' => $barang->id,
            'supplier_id' => $request->supplier_id,
            'harga_beli' => $request->harga_beli,
            'is_preferred' => $request->boolean('is_preferred'),
        ]);

        return back()->with('success', 'Supplier berhasil ditambahkan ke barang ini.');
    }

    public function destroy(Barang $barang, BarangSupplier $barangSupplier)
    {
        $barangSupplier->delete();
        return back()->with('success', 'Supplier berhasil dihapus dari barang ini.');
    }

    public function setPreferred(Barang $barang, BarangSupplier $barangSupplier)
    {
        BarangSupplier::where('barang_id', $barang->id)->update(['is_preferred' => false]);
        $barangSupplier->update(['is_preferred' => true]);
        return back()->with('success', 'Supplier utama berhasil diubah.');
    }
}