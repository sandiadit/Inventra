@extends('layouts.app')
@section('title', 'Detail Supplier')

@section('page-actions')
    <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-warning">
        <i class="bi bi-pencil me-1"></i> Edit
    </a>
@endsection

@section('content')
    <div class="row g-4">
        {{-- Info Supplier --}}
        <div class="col-md-4">
            <div class="card card-top-accent">
                <div class="card-header bg-white fw-semibold">Info Supplier</div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <th width="40%">Kode</th>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $supplier->kode }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $supplier->nama }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>{{ $supplier->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $supplier->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $supplier->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>{{ $supplier->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Daftar Barang dari Supplier ini --}}
        <div class="col-md-8">
            <div class="card card-top-accent">
                <div class="card-header bg-white fw-semibold">
                    Barang dari Supplier Ini
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-green-header">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th class="text-end pe-3">Harga Beli</th>
                                <th class="text-center">Preferred</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->barangs as $barang)
                                <tr>
                                    <td class="ps-3 text-muted">{{ $loop->iteration }}</td>
                                    <td><span class="badge bg-light text-dark border font-monospace">{{ $barang->kode }}</span>
                                    </td>
                                    <td>{{ $barang->nama }}</td>
                                    <td class="text-end pe-3">Rp {{ number_format($barang->pivot->harga_beli, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if($barang->pivot->is_preferred)
                                            <span class="badge bg-success"><i class="bi bi-star-fill me-1"></i>Utama</span>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada barang terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection