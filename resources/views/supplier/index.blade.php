@extends('layouts.app')
@section('title', 'Supplier')

@section('page-actions')
    <a href="{{ route('supplier.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle"></i> Tambah Supplier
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
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th class="text-center">Jml Barang</th>
                            <th class="text-center">Jml PO</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr>
                                <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                                <td><span class="badge bg-light text-dark border font-monospace">{{ $supplier->kode }}</span>
                                </td>
                                <td class="fw-medium">
                                    <a href="{{ route('supplier.show', $supplier) }}" class="text-decoration-none text-dark">
                                        {{ $supplier->nama }}
                                    </a>
                                </td>
                                <td class="text-muted">{{ $supplier->telepon ?? '-' }}</td>
                                <td class="text-muted">{{ $supplier->email ?? '-' }}</td>
                                <td class="text-center"><span
                                        class="badge bg-info text-dark">{{ $supplier->barangs_count }}</span></td>
                                <td class="text-center"><span
                                        class="badge bg-secondary">{{ $supplier->purchase_orders_count }}</span></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('supplier.show', $supplier) }}" class="btn btn-outline-info"><i
                                                class="bi bi-eye"></i></a>
                                        <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-outline-warning"><i
                                                class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger"
                                            data-url="{{ route('supplier.destroy', $supplier) }}"
                                            data-name="{{ $supplier->nama }}"
                                            onclick="confirmDelete(this.dataset.url, this.dataset.name)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">Belum ada data supplier.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div class="small text-muted">Total: {{ $suppliers->total() }} supplier</div>
            {{ $suppliers->links() }}
        </div>
    </div>
@endsection