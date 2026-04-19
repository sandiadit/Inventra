<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('barangs', 'purchaseOrders')->latest()->paginate(10);
        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        $kode = 'SUP-' . str_pad(Supplier::count() + 1, 3, '0', STR_PAD_LEFT);
        return view('supplier.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:suppliers,kode',
            'nama' => 'required|string|max:200',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        Supplier::create($request->all());

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load([
            'barangs' => function ($q) {
                $q->withPivot('harga_beli', 'is_preferred');
            }
        ]);
        return view('supplier.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'kode' => 'required|unique:suppliers,kode,' . $supplier->id,
            'nama' => 'required|string|max:200',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $supplier->update($request->all());

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil diupdate.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}