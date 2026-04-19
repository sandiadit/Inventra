@extends('layouts.app')
@section('title', 'Catat Barang Masuk')

@section('content')
    <div class="card">
        <div class="card-header">Catat Barang Masuk</div>
        <div class="card-body">
            <form action="{{ route('incoming.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Barang</label>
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
                <div class="row">
                    <div class="col mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                            value="{{ old('jumlah', 1) }}" min="1">
                        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', date('Y-m-d')) }}">
                        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sumber</label>
                    <input type="text" name="sumber" class="form-control" value="{{ old('sumber') }}"
                        placeholder="Nama supplier, pengadaan, dll">
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
                </div>
                <a href="{{ route('incoming.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
@endsection