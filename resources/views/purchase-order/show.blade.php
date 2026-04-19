@extends('layouts.app')
@section('title', 'Detail PO: ' . $purchaseOrder->kode)

@section('page-actions')
    @if($purchaseOrder->status === 'draft')
        <form action="{{ route('purchase-order.approve', $purchaseOrder) }}" method="POST" class="d-inline">
            @csrf @method('PATCH')
            <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Approve</button>
        </form>
    @endif
    @if($purchaseOrder->status === 'approved')
        <form action="{{ route('purchase-order.receive', $purchaseOrder) }}" method="POST" class="d-inline"
            onsubmit="return confirm('Konfirmasi barang diterima? Stok akan bertambah otomatis.')">
            @csrf @method('PATCH')
            <button class="btn btn-primary"><i class="bi bi-box-arrow-in-down me-1"></i>Terima Barang</button>
        </form>
    @endif
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-top-accent">
                <div class="card-header bg-white fw-semibold">Info PO</div>
                <div class="card-body">
                    @php
                        $statusBadge = ['draft' => 'bg-secondary', 'approved' => 'bg-primary', 'received' => 'bg-success', 'cancelled' => 'bg-danger'];
                    @endphp
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <th>Kode PO</th>
                            <td><span
                                    class="badge bg-light text-dark border font-monospace">{{ $purchaseOrder->kode }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>{{ $purchaseOrder->supplier->nama }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Oleh</th>
                            <td>{{ $purchaseOrder->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Tgl Order</th>
                            <td>{{ \Carbon\Carbon::parse($purchaseOrder->tanggal_order)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Est. Datang</th>
                            <td>{{ $purchaseOrder->tanggal_estimasi_datang ? \Carbon\Carbon::parse($purchaseOrder->tanggal_estimasi_datang)->format('d/m/Y') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><span
                                    class="badge {{ $statusBadge[$purchaseOrder->status] }}">{{ ucfirst($purchaseOrder->status) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <td class="fw-bold text-success">Rp {{ number_format($purchaseOrder->total, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Catatan</th>
                            <td>{{ $purchaseOrder->catatan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card card-top-accent">
                <div class="card-header bg-white fw-semibold">Item Barang</div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-green-header">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end pe-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseOrder->items as $item)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td><span
                                            class="badge bg-light text-dark border font-monospace">{{ $item->barang->kode }}</span>
                                    </td>
                                    <td>{{ $item->barang->nama }}</td>
                                    <td class="text-center">{{ $item->jumlah }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="text-end pe-3 fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="5" class="text-end fw-bold pe-3">Total</td>
                                <td class="text-end pe-3 fw-bold text-success fs-6">Rp
                                    {{ number_format($purchaseOrder->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection