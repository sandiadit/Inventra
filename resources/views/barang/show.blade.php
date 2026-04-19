@extends('layouts.app')
@section('title', 'Detail Barang')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-warning d-flex align-items-center gap-2">
            <i class="bi bi-pencil-square"></i> Edit Barang
        </a>
        <button type="button" class="btn btn-outline-danger" data-url="{{ route('barang.destroy', $barang) }}"
            data-name="{{ $barang->nama }}" onclick="confirmDelete(this.dataset.url, this.dataset.name)">
            <i class="bi bi-trash me-1"></i>Hapus
        </button>
        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
@endsection

@section('content')
    <div class="row g-4">

        {{-- Left: Info Card --}}
        <div class="col-md-4">
            <div class="card card-top-accent h-100">
                <div class="card-body text-center py-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-3"
                        style="width:80px;height:80px;background:linear-gradient(135deg,var(--accent),var(--primary))">
                        <i class="bi bi-box-seam text-white fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-0">{{ $barang->nama }}</h5>
                    <span class="badge bg-light text-dark border font-monospace mt-2">{{ $barang->kode }}</span>

                    <div class="mt-4 text-start">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <td class="text-muted small">Kategori</td>
                                <td class="fw-semibold small text-end">{{ $barang->kategori->nama }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Satuan</td>
                                <td class="fw-semibold small text-end">{{ $barang->satuan->nama }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Lokasi</td>
                                <td class="fw-semibold small text-end">{{ $barang->lokasi ?? '—' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted small">Stok Min.</td>
                                <td class="fw-semibold small text-end">{{ $barang->stok_minimum }}</td>
                            </tr>
                            <tr class="border-top">
                                <td class="text-muted small pt-2">Stok Saat Ini</td>
                                <td class="pt-2 text-end">
                                    @if($barang->stok <= $barang->stok_minimum)
                                        <span class="badge bg-danger rounded-pill px-3 fs-6">{{ $barang->stok }}</span>
                                    @else
                                        <span class="badge bg-success rounded-pill px-3 fs-6">{{ $barang->stok }}</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    @if($barang->keterangan)
                        <div class="mt-3 p-3 rounded-3 text-start" style="background:var(--bg)">
                            <div class="text-muted small mb-1"><i class="bi bi-chat-left-text me-1"></i>Keterangan</div>
                            <div class="small">{{ $barang->keterangan }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right --}}
        <div class="col-md-8 d-flex flex-column gap-4">

            {{-- Section Supplier --}}
            <div class="card card-top-accent">
                <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-truck me-2 text-success"></i>Supplier Barang Ini</span>
                    <button class="btn btn-sm btn-outline-success" type="button" data-bs-toggle="collapse"
                        data-bs-target="#formSupplier">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Supplier
                    </button>
                </div>

                {{-- Form Tambah Supplier (collapsible) --}}
                <div class="collapse" id="formSupplier">
                    <div class="card-body border-bottom bg-light">
                        <form action="{{ route('barang-supplier.store', $barang) }}" method="POST"
                            class="row g-2 align-items-end">
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label small">Supplier</label>
                                <select name="supplier_id"
                                    class="form-select form-select-sm @error('supplier_id') is-invalid @enderror">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->id }}">{{ $sup->nama }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Harga Beli</label>
                                <input type="number" name="harga_beli" class="form-control form-control-sm" placeholder="0"
                                    min="0">
                            </div>
                            <div class="col-md-2 d-flex align-items-end pb-1">
                                <div class="form-check">
                                    <input type="checkbox" name="is_preferred" value="1" class="form-check-input"
                                        id="isPreferred">
                                    <label class="form-check-label small" for="isPreferred">Utama</label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-save me-1"></i>Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Tabel Supplier --}}
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-green-header">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Supplier</th>
                                <th class="text-end">Harga Beli</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barang->suppliers as $sup)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('supplier.show', $sup) }}" class="text-decoration-none">
                                            {{ $sup->nama }}
                                        </a>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        Rp {{ number_format($sup->pivot->harga_beli, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if($sup->pivot->is_preferred)
                                            <span class="badge bg-success">
                                                <i class="bi bi-star-fill me-1"></i>Utama
                                            </span>
                                        @else
                                            <form action="{{ route('barang-supplier.preferred', [$barang, $sup->pivot->id]) }}"
                                                method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-outline-secondary btn-sm">Jadikan Utama</button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('barang-supplier.destroy', [$barang, $sup->pivot->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus supplier ini dari barang?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3 small">
                                        Belum ada supplier terdaftar untuk barang ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tabs Riwayat Transaksi --}}
            <div class="card">
                <div class="card-header bg-white border-bottom">
                    <ul class="nav nav-tabs card-header-tabs" id="historyTabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tabMasuk">
                                <i class="bi bi-box-arrow-in-down me-1 text-success"></i>Masuk
                                <span class="badge bg-success rounded-pill ms-1">{{ $riwayatMasuk->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabKeluar">
                                <i class="bi bi-box-arrow-up me-1 text-danger"></i>Keluar
                                <span class="badge bg-danger rounded-pill ms-1">{{ $riwayatKeluar->count() }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabPinjam">
                                <i class="bi bi-arrow-left-right me-1 text-primary"></i>Peminjaman
                                <span class="badge bg-primary rounded-pill ms-1">{{ $riwayatPinjam->count() }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content">

                        {{-- Tab Masuk --}}
                        <div class="tab-pane fade show active" id="tabMasuk">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Tanggal</th>
                                            <th class="text-center">Jumlah</th>
                                            <th>Sumber</th>
                                            <th>Dicatat Oleh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($riwayatMasuk as $r)
                                            <tr>
                                                <td class="ps-4 small">{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                                                </td>
                                                <td class="text-center"><span class="badge bg-success">+{{ $r->jumlah }}</span>
                                                </td>
                                                <td class="small text-muted">{{ $r->sumber ?? '—' }}</td>
                                                <td class="small text-muted">{{ $r->user->name }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4 small">Belum ada riwayat
                                                    masuk.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab Keluar --}}
                        <div class="tab-pane fade" id="tabKeluar">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Tanggal</th>
                                            <th class="text-center">Jumlah</th>
                                            <th>Alasan</th>
                                            <th>Dicatat Oleh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($riwayatKeluar as $r)
                                            <tr>
                                                <td class="ps-4 small">{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                                                </td>
                                                <td class="text-center"><span class="badge bg-danger">-{{ $r->jumlah }}</span>
                                                </td>
                                                <td class="small text-muted">{{ ucfirst(str_replace('_', ' ', $r->alasan)) }}
                                                </td>
                                                <td class="small text-muted">{{ $r->user->name }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted py-4 small">Belum ada riwayat
                                                    keluar.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Tab Pinjam --}}
                        <div class="tab-pane fade" id="tabPinjam">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Peminjam</th>
                                            <th class="text-center">Jml</th>
                                            <th>Pinjam</th>
                                            <th>Batas</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($riwayatPinjam as $r)
                                            <tr>
                                                <td class="ps-4 small">{{ $r->user->name }}</td>
                                                <td class="text-center"><span class="badge bg-primary">{{ $r->jumlah }}</span>
                                                </td>
                                                <td class="small text-muted">
                                                    {{ \Carbon\Carbon::parse($r->tanggal_pinjam)->format('d M Y') }}
                                                </td>
                                                <td class="small text-muted">
                                                    {{ \Carbon\Carbon::parse($r->tanggal_kembali_rencana)->format('d M Y') }}
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $s = match ($r->status) {
                                                            'pending' => 'warning text-dark',
                                                            'dipinjam' => 'primary',
                                                            'dikembalikan' => 'success',
                                                            'rejected' => 'danger',
                                                            default => 'secondary'
                                                        };
                                                    @endphp
                                                    <span class="badge bg-{{ $s }} small">{{ ucfirst($r->status) }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4 small">Belum ada riwayat
                                                    peminjaman.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection