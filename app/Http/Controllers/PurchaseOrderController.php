<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Incoming;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $pos = PurchaseOrder::with('supplier', 'user')->latest()->paginate(10);
        return view('purchase-order.index', compact('pos'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        $barangs = Barang::orderBy('nama')->get(['id', 'kode', 'nama']);
        $kode = 'PO-' . date('Y') . '-' . str_pad(PurchaseOrder::count() + 1, 4, '0', STR_PAD_LEFT);

        // Mapping supplier_id => barang dengan harga
        $supplierBarangs = [];
        foreach ($suppliers as $supplier) {
            $supplierBarangs[$supplier->id] = $supplier->barangs()
                ->get(['barangs.id', 'barangs.kode', 'barangs.nama'])
                ->map(fn($b) => [
                    'id' => $b->id,
                    'kode' => $b->kode,
                    'nama' => $b->nama,
                    'harga' => $b->pivot->harga_beli,
                ]);
        }

        return view('purchase-order.create', compact('suppliers', 'barangs', 'kode', 'supplierBarangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:purchase_orders,kode',
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal_order' => 'required|date',
            'tanggal_estimasi_datang' => 'nullable|date|after_or_equal:tanggal_order',
            'catatan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $total = collect($request->items)->sum(fn($i) => $i['jumlah'] * $i['harga_satuan']);

            $po = PurchaseOrder::create([
                'kode' => $request->kode,
                'supplier_id' => $request->supplier_id,
                'user_id' => Auth::id(),
                'status' => 'draft',
                'tanggal_order' => $request->tanggal_order,
                'tanggal_estimasi_datang' => $request->tanggal_estimasi_datang,
                'total' => $total,
                'catatan' => $request->catatan,
            ]);

            foreach ($request->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'barang_id' => $item['barang_id'],
                    'harga_satuan' => $item['harga_satuan'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['jumlah'] * $item['harga_satuan'],
                ]);
            }
        });

        return redirect()->route('purchase-order.index')
            ->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier', 'user', 'items.barang');
        return view('purchase-order.show', compact('purchaseOrder'));
    }

    public function approve(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Hanya PO berstatus draft yang bisa diapprove.');
        }

        $purchaseOrder->update(['status' => 'approved']);
        return back()->with('success', 'PO berhasil diapprove.');
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if (!in_array($purchaseOrder->status, ['draft', 'approved'])) {
            return back()->with('error', 'PO tidak bisa dibatalkan.');
        }

        $purchaseOrder->update(['status' => 'cancelled']);
        return back()->with('success', 'PO berhasil dibatalkan.');
    }

    public function receive(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'approved') {
            return back()->with('error', 'Hanya PO berstatus approved yang bisa diterima.');
        }

        DB::transaction(function () use ($purchaseOrder) {
            foreach ($purchaseOrder->items as $item) {
                // Buat incoming otomatis per item
                Incoming::create([
                    'barang_id' => $item->barang_id,
                    'user_id' => Auth::id(),
                    'jumlah' => $item->jumlah,
                    'sumber' => $purchaseOrder->supplier->nama,
                    'tanggal' => now()->toDateString(),
                    'keterangan' => 'Dari PO: ' . $purchaseOrder->kode,
                    'purchase_order_id' => $purchaseOrder->id,
                ]);

                // Naikkan stok
                Barang::find($item->barang_id)->increment('stok', $item->jumlah);
            }

            $purchaseOrder->update(['status' => 'received']);
        });

        return back()->with('success', 'Barang diterima, stok otomatis bertambah.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Hanya PO berstatus draft yang bisa dihapus.');
        }

        $purchaseOrder->delete();
        return redirect()->route('purchase-order.index')
            ->with('success', 'PO berhasil dihapus.');
    }
}