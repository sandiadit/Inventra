@extends('layouts.app')
@section('title', 'Buat Purchase Order')

@section('styles')
    <style>
        #items-container .item-row {
            background: #f8fffe;
            border: 1px solid #d4edda;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 8px;
        }
    </style>
@endsection

@section('content')
    <form action="{{ route('purchase-order.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            {{-- Info PO --}}
            <div class="col-md-5">
                <div class="card card-top-accent">
                    <div class="card-header bg-white fw-semibold">Info Purchase Order</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Kode PO</label>
                            <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                                value="{{ old('kode', $kode) }}">
                            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Supplier</label>
                            <select name="supplier_id" id="supplierSelect"
                                class="form-select @error('supplier_id') is-invalid @enderror">
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <label class="form-label">Tanggal Order</label>
                                <input type="date" name="tanggal_order" class="form-control"
                                    value="{{ old('tanggal_order', date('Y-m-d')) }}">
                            </div>
                            <div class="col mb-3">
                                <label class="form-label">Est. Datang</label>
                                <input type="date" name="tanggal_estimasi_datang" class="form-control"
                                    value="{{ old('tanggal_estimasi_datang') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Items --}}
            <div class="col-md-7">
                <div class="card card-top-accent">
                    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                        <span>Item Barang</span>
                        <button type="button" class="btn btn-success btn-sm" onclick="addItem()">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Item
                        </button>
                    </div>
                    <div class="card-body">
                        @error('items')<div class="alert alert-danger small">{{ $message }}</div>@enderror
                        <div id="items-container"></div>
                        <div class="border-top pt-3 mt-2 text-end">
                            <span class="fw-semibold">Total: </span>
                            <span class="fs-5 fw-bold text-success" id="grandTotal">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('purchase-order.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i>Simpan PO
            </button>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        const allBarangs = @json($barangs);
        const supplierBarangs = @json($supplierBarangs);
        let itemCount = 0;

        function addItem() {
            const supplierId = document.getElementById('supplierSelect').value;
            const barangs = supplierId && supplierBarangs[supplierId] ? supplierBarangs[supplierId] : allBarangs;

            const div = document.createElement('div');
            div.className = 'item-row';
            div.id = 'item_' + itemCount;

            let options = '<option value="">-- Pilih Barang --</option>';
            barangs.forEach(b => {
                options += `<option value="${b.id}" data-harga="${b.harga || 0}">${b.nama} (${b.kode})</option>`;
            });

            div.innerHTML = `
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small mb-1">Barang</label>
                    <select name="items[${itemCount}][barang_id]" class="form-select form-select-sm" onchange="autoFillHarga(this, ${itemCount})">
                        ${options}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Harga Satuan</label>
                    <input type="number" name="items[${itemCount}][harga_satuan]" id="harga_${itemCount}"
                        class="form-control form-control-sm" placeholder="0" min="0" oninput="recalcTotal()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Jumlah</label>
                    <input type="number" name="items[${itemCount}][jumlah]" id="jumlah_${itemCount}"
                        class="form-control form-control-sm" value="1" min="1" oninput="recalcTotal()">
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeItem(${itemCount})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>`;

            document.getElementById('items-container').appendChild(div);
            itemCount++;
        }

        function autoFillHarga(select, idx) {
            const harga = select.options[select.selectedIndex].dataset.harga || 0;
            document.getElementById('harga_' + idx).value = harga;
            recalcTotal();
        }

        function removeItem(idx) {
            document.getElementById('item_' + idx).remove();
            recalcTotal();
        }

        function recalcTotal() {
            let total = 0;
            document.querySelectorAll('[id^="harga_"]').forEach((el, i) => {
                const idx = el.id.replace('harga_', '');
                const jumlah = parseFloat(document.getElementById('jumlah_' + idx)?.value || 0);
                const harga = parseFloat(el.value || 0);
                total += jumlah * harga;
            });
            document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Auto reload barang list saat supplier diganti
        document.getElementById('supplierSelect').addEventListener('change', function () {
            document.getElementById('items-container').innerHTML = '';
            itemCount = 0;
            recalcTotal();
        });

        // Tambah 1 item default
        addItem();
    </script>
@endsection