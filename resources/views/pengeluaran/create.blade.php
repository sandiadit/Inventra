@extends('layouts.app')
@section('title', 'Catat Pengeluaran Barang')

@section('content')
    <div class="card">
        <div class="card-header">Catat Pengeluaran Barang</div>
        <div class="card-body">
            <form action="{{ route('pengeluaran.store') }}" method="POST">
                @csrf

                {{-- Barang --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Barang <span class="text-danger">*</span></label>
                    <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama }} (Stok: {{ $barang->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Penerima & Departemen --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Penerima / Nama Karyawan</label>
                        <input type="text" name="penerima"
                            class="form-control @error('penerima') is-invalid @enderror"
                            value="{{ old('penerima') }}"
                            placeholder="Nama karyawan yang menerima barang">
                        @error('penerima')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Departemen / Bagian</label>
                        <input type="text" name="departemen"
                            class="form-control @error('departemen') is-invalid @enderror"
                            value="{{ old('departemen') }}"
                            placeholder="Misal: Produksi, QC, Maintenance...">
                        @error('departemen')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Jumlah & Tanggal --}}
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                            value="{{ old('jumlah', 1) }}" min="1">
                        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col mb-3">
                        <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', date('Y-m-d')) }}">
                        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Alasan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan Keluar <span class="text-danger">*</span></label>
                    <select name="alasan" class="form-select @error('alasan') is-invalid @enderror">
                        <option value="">-- Pilih Alasan --</option>
                        <option value="habis_pakai" {{ old('alasan') == 'habis_pakai' ? 'selected' : '' }}>Habis Pakai</option>
                        <option value="rusak"       {{ old('alasan') == 'rusak'       ? 'selected' : '' }}>Rusak</option>
                        <option value="hilang"      {{ old('alasan') == 'hilang'      ? 'selected' : '' }}>Hilang</option>
                        <option value="lainnya"     {{ old('alasan') == 'lainnya'     ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('alasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Keterangan --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"
                        placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                </div>

                <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
@endsection