@extends('layouts.app')
@section('title', 'Kategori')

@section('page-actions')
    <a href="{{ route('kategori.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
@endsection

@section('content')
    <div class="card card-top-accent">
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-green-header">
                        <tr>
                            <th class="ps-4" style="width:50px">#</th>
                            <th>Nama Kategori</th>
                            <th>Keterangan</th>
                            <th class="text-center pe-4" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $kategori)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $loop->iteration + ($kategoris->currentPage() - 1) * $kategoris->perPage() }}
                                </td>
                                <td class="fw-medium">
                                    {{ $kategori->nama }}
                                </td>
                                <td class="text-muted">
                                    {{ $kategori->keterangan ?? '-' }}
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Hapus" 
                                            data-url="{{ route('kategori.destroy', $kategori) }}" data-name="{{ $kategori->nama }}" 
                                            onclick="confirmDelete(this.dataset.url, this.dataset.name)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                    <div class="fw-semibold text-muted">Tidak ada data kategori ditemukan</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Menampilkan {{ $kategoris->firstItem() ?? 0 }}-{{ $kategoris->lastItem() ?? 0 }} dari {{ $kategoris->total() }} kategori
            </div>
            {{ $kategoris->links() }}
        </div>
    </div>
@endsection