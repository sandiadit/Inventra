@extends('layouts.app')
@section('title', 'Purchase Order')

@section('page-actions')
    <a href="{{ route('purchase-order.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle"></i> Buat PO
    </a>
@endsection

@section('content')
    <div class="card card-top-accent">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-green-header">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Kode PO</th>
                            <th>Supplier</th>
                            <th>Tgl Order</th>
                            <th>Est. Datang</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $statusBadge = [
                                'draft' => 'bg-secondary',
                                'approved' => 'bg-primary',
                                'received' => 'bg-success',
                                'cancelled' => 'bg-danger',
                            ];
                        @endphp
                        @forelse($pos as $po)
                            <tr>
                                <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                <td><span class="badge bg-light text-dark border font-monospace">{{ $po->kode }}</span></td>
                                <td>{{ $po->supplier->nama }}</td>
                                <td>{{ \Carbon\Carbon::parse($po->tanggal_order)->format('d/m/Y') }}</td>
                                <td>{{ $po->tanggal_estimasi_datang ? \Carbon\Carbon::parse($po->tanggal_estimasi_datang)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="text-end fw-semibold">Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $statusBadge[$po->status] }}">{{ ucfirst($po->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('purchase-order.show', $po) }}" class="btn btn-outline-info"><i
                                                class="bi bi-eye"></i></a>
                                        @if($po->status === 'draft')
                                            <form action="{{ route('purchase-order.approve', $po) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-outline-success" title="Approve"><i
                                                        class="bi bi-check-lg"></i></button>
                                            </form>
                                            <button class="btn btn-outline-danger"
                                                data-url="{{ route('purchase-order.destroy', $po) }}" data-name="{{ $po->kode }}"
                                                onclick="confirmDelete(this.dataset.url, this.dataset.name)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                        @if($po->status === 'approved')
                                            <form action="{{ route('purchase-order.receive', $po) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Konfirmasi barang sudah diterima? Stok akan otomatis bertambah.')">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-outline-primary" title="Terima Barang">
                                                    <i class="bi bi-box-arrow-in-down"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('purchase-order.cancel', $po) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-outline-danger" title="Cancel"><i
                                                        class="bi bi-x-lg"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">Belum ada Purchase Order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div class="small text-muted">Total: {{ $pos->total() }} PO</div>
            {{ $pos->links() }}
        </div>
    </div>
@endsection