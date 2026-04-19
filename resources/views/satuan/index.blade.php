@extends('layouts.app')
@section('title', 'Satuan')

@section('page-actions')
    <a href="{{ route('satuan.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Satuan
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
                            <th>Nama Satuan</th>
                            <th class="text-center pe-4" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($satuans as $satuan)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $loop->iteration + ($satuans->currentPage() - 1) * $satuans->perPage() }}
                                </td>
                                <td class="fw-medium">
                                    {{ $satuan->nama }}
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('satuan.edit', $satuan) }}" class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" title="Hapus" 
                                            data-url="{{ route('satuan.destroy', $satuan) }}" data-name="{{ $satuan->nama }}" 
                                            onclick="confirmDelete(this.dataset.url, this.dataset.name)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary opacity-25"></i>
                                    <div class="fw-semibold text-muted">Tidak ada data satuan ditemukan</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Menampilkan {{ $satuans->firstItem() ?? 0 }}-{{ $satuans->lastItem() ?? 0 }} dari {{ $satuans->total() }} satuan
            </div>
            {{ $satuans->links() }}
        </div>
    </div>
@endsection