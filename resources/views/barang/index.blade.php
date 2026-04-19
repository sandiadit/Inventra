@extends('layouts.app')
@section('title', 'Manajemen Barang')

@section('page-actions')
    <a href="{{ route('barang.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Barang
    </a>
@endsection

@section('content')
    <div class="card card-top-accent">

        <div class="card-header bg-white border-bottom p-3">
            <form method="GET" action="{{ route('barang.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="Cari nama, kode, atau lokasi..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    @if(request('search') || request('kategori_id'))
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary px-3" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if(request('search') || request('kategori_id'))
            <div class="px-4 py-2 bg-success bg-opacity-10 border-bottom small text-success">
                <i class="bi bi-info-circle me-1"></i>
                Menampilkan <strong>{{ $barangs->total() }}</strong> hasil
                @if(request('search'))
                    untuk "<strong>{{ request('search') }}</strong>"
                @endif
                @if(request('kategori_id'))
                    dalam kategori yang dipilih
                @endif
            </div>
        @endif

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-green-header">
                        <tr>
                            <th class="ps-4" style="width:50px">#</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                            <th>Satuan</th>
                            <th>Lokasi</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barangs as $barang)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $loop->iteration + ($barangs->currentPage() - 1) * $barangs->perPage() }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $barang->kode }}</span>
                                </td>
                                <td class="fw-medium">
                                    <a href="{{ route('barang.show', $barang) }}" class="text-decoration-none text-dark">
                                        {{ $barang->nama }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                        {{ $barang->kategori->nama }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($barang->stok <= $barang->stok_minimum)
                                        <span class="badge bg-danger rounded-pill px-3">
                                            <i class="bi bi-exclamation-triangle me-1"></i>{{ $barang->stok }}
                                        </span>
                                    @else
                                        <span class="badge bg-success rounded-pill px-3">{{ $barang->stok }}</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $barang->satuan->nama }}</td>
                                <td class="text-muted small">
                                    @if($barang->lokasi)
                                        <i class="bi bi-geo-alt me-1"></i>{{ $barang->lokasi }}
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('barang.show', $barang) }}" class="btn btn-outline-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-outline-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Hapus"
                                            data-url="{{ route('barang.destroy', $barang) }}" data-name="{{ $barang->nama }}"
                                            onclick="confirmDelete(this.dataset.url, this.dataset.name)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                    <div class="fw-semibold text-muted">Tidak ada data ditemukan</div>
                                    @if(request('search'))
                                        <div class="small text-muted">
                                            Coba kata kunci lain atau <a href="{{ route('barang.index') }}">reset filter</a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Menampilkan {{ $barangs->firstItem() }}-{{ $barangs->lastItem() }} dari {{ $barangs->total() }} barang
            </div>
            {{ $barangs->links() }}
        </div>

    </div>
@endsection