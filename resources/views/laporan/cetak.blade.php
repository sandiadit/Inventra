<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan Inventaris — {{ \Carbon\Carbon::create($tahun, $bulan, 1)->format('F Y') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            background: #d0d0d0;
        }

        .no-print {
            position: fixed;
            top: 16px;
            right: 16px;
            z-index: 9999;
            display: flex;
            gap: 8px;
        }
        .no-print button, .no-print a {
            background: #1a1a2e;
            color: #fff;
            border: none;
            padding: 10px 22px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: Arial, sans-serif;
        }
        .no-print a { background: #555; }

        /* ── Page ── */
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 24px auto;
            background: #fff;
            padding: 20mm 22mm 20mm 28mm;
            box-shadow: 0 2px 20px rgba(0,0,0,.25);
            position: relative;
        }

        /* ── Outer border frame (like official docs) ── */
        .page::before {
            content: '';
            position: absolute;
            top: 10mm;
            left: 15mm;
            right: 10mm;
            bottom: 10mm;
            border: 2px solid #000;
            pointer-events: none;
        }
        .page::after {
            content: '';
            position: absolute;
            top: 11.5mm;
            left: 16.5mm;
            right: 11.5mm;
            bottom: 11.5mm;
            border: 0.5px solid #000;
            pointer-events: none;
        }

        /* ── Letterhead ── */
        .letterhead {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 12px;
            border-bottom: 3px solid #000;
            margin-bottom: 4px;
        }
        .letterhead .org-logo {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .letterhead .org-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .letterhead .org-info {
            flex: 1;
        }
        .letterhead .org-info h1 {
            font-size: 18pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            line-height: 1;
        }
        .letterhead .org-info .org-sub {
            font-size: 10pt;
            margin-top: 3px;
            color: #333;
            letter-spacing: .5px;
        }
        .letterhead .org-info .org-address {
            font-size: 8.5pt;
            color: #555;
            margin-top: 2px;
        }

        .letterhead-rule {
            height: 5px;
            background: #000;
            margin-bottom: 12px;
        }
        .letterhead-rule-thin {
            height: 1.5px;
            background: #000;
            margin-top: 1px;
            margin-bottom: 14px;
        }

        /* ── Document Title Block ── */
        .doc-title-block {
            text-align: center;
            margin-bottom: 10px;
        }
        .doc-title-block h2 {
            font-size: 14pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: underline;
        }
        .doc-title-block .doc-nomor {
            font-size: 10pt;
            margin-top: 3px;
            color: #333;
        }

        /* ── Info Table ── */
        .info-table {
            width: 100%;
            font-size: 10pt;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 2px 4px;
            vertical-align: top;
            border: none;
        }
        .info-table td:first-child { width: 30%; font-weight: normal; }
        .info-table td:nth-child(2) { width: 5px; }

        /* ── Section Heading ── */
        .section {
            margin-bottom: 14px;
            page-break-inside: avoid;
        }
        .section-num-title {
            font-size: 11pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 6px;
            padding-bottom: 3px;
            border-bottom: 1.5px solid #000;
        }

        /* ── Summary Table ── */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10.5pt;
        }
        .summary-table th {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: center;
            background: #f0f0f0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9.5pt;
            letter-spacing: .3px;
        }
        .summary-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }
        .summary-table .s-value {
            font-size: 15pt;
            font-weight: 700;
            line-height: 1.2;
        }
        .summary-table .s-sub {
            font-size: 8pt;
            color: #555;
        }

        /* ── Data Tables ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
            margin-bottom: 4px;
        }
        .data-table thead tr {
            background: #e8e8e8;
        }
        .data-table th {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: center;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 8.5pt;
            letter-spacing: .2px;
        }
        .data-table td {
            border: 1px solid #000;
            padding: 3.5px 6px;
            vertical-align: middle;
            font-size: 9.5pt;
        }
        .data-table tbody tr:nth-child(even) td {
            background: #f7f7f7;
        }
        .data-table tfoot td {
            border: 1px solid #000;
            padding: 4px 6px;
            font-weight: 700;
            background: #ebebeb;
        }
        .data-table .no-data td {
            text-align: center;
            font-style: italic;
            color: #666;
            padding: 8px;
        }
        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .text-bold   { font-weight: 700; }
        .overdue-row td { background: #f5f5f5 !important; }

        /* ── Signature Block ── */
        .signature-section {
            margin-top: 20px;
            page-break-inside: avoid;
        }
        .signature-section .sig-row {
            display: flex;
            justify-content: space-between;
        }
        .signature-block {
            width: 30%;
            text-align: center;
        }
        .signature-block .sig-place-date {
            font-size: 10pt;
            margin-bottom: 2px;
        }
        .signature-block .sig-title {
            font-size: 10pt;
            margin-bottom: 55px;
        }
        .signature-block .sig-name {
            font-size: 10.5pt;
            font-weight: 700;
            text-decoration: underline;
        }
        .signature-block .sig-nip {
            font-size: 9pt;
            color: #444;
        }

        /* ── Footer ── */
        .doc-footer {
            margin-top: 14px;
            padding-top: 6px;
            border-top: 1px solid #000;
            font-size: 8pt;
            color: #555;
            display: flex;
            justify-content: space-between;
        }

        /* ── Print ── */
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .page {
                margin: 0;
                box-shadow: none;
                padding: 20mm 22mm 20mm 28mm;
            }
            .page::before {
                top: 8mm; left: 12mm; right: 8mm; bottom: 8mm;
            }
            .page::after {
                top: 9.5mm; left: 13.5mm; right: 9.5mm; bottom: 9.5mm;
            }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
            .section { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

{{-- ── Print Toolbar ── --}}
<div class="no-print">
    <button onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    <a href="{{ route('laporan.index', ['bulan' => $bulan, 'tahun' => $tahun]) }}">← Kembali</a>
</div>

<div class="page">

    {{-- ══════════════ KOP SURAT ══════════════ --}}
    <div class="letterhead">
        <div class="org-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </div>
        <div class="org-info">
            <h1>Inventra</h1>
            <div class="org-sub">Sistem Manajemen Inventaris Terpadu</div>
            <div class="org-address">
                Laporan dicetak: {{ now()->isoFormat('dddd, D MMMM Y') }} pukul {{ now()->format('H:i') }} WIB
                &nbsp;·&nbsp; Dicetak oleh: {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
            </div>
        </div>
    </div>
    <div style="height:3px;background:#000;margin-bottom:1px;"></div>
    <div style="height:1px;background:#000;margin-bottom:14px;"></div>

    {{-- ══════════════ JUDUL DOKUMEN ══════════════ --}}
    <div class="doc-title-block">
        <h2>Laporan Bulanan Inventaris</h2>
        <div class="doc-nomor">
            Periode: {{ \Carbon\Carbon::create($tahun, $bulan, 1)->isoFormat('MMMM YYYY') }}
        </div>
    </div>

    {{-- ══════════════ INFO DOKUMEN ══════════════ --}}
    <table class="info-table">
        <tr>
            <td>Nomor Dokumen</td>
            <td>:</td>
            <td>LAP/INV/{{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }}</td>
            <td style="width:30%">Bulan Pelaporan</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::create($tahun, $bulan, 1)->isoFormat('MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td>Tanggal Cetak</td>
            <td>:</td>
            <td>{{ now()->isoFormat('D MMMM Y') }}</td>
            <td>Diperiksa Oleh</td>
            <td>:</td>
            <td>___________________________</td>
        </tr>
        <tr>
            <td>Dibuat Oleh</td>
            <td>:</td>
            <td>{{ auth()->user()->name }}</td>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ ucfirst(auth()->user()->role) }}</td>
        </tr>
    </table>

    <div style="border-top:1px solid #000;margin-bottom:14px;"></div>

    {{-- ══════════════ RINGKASAN EKSEKUTIF ══════════════ --}}
    <div class="section">
        <div class="section-num-title">Ringkasan Eksekutif</div>
        <table class="summary-table">
            <thead>
                <tr>
                    <th>Barang Masuk</th>
                    <th>Barang Keluar</th>
                    <th>Peminjaman</th>
                    <th>Nilai PO Diterima</th>
                    <th>Total PO Bulan Ini</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="s-value">{{ $totalUnitMasuk }}</div>
                        <div class="s-sub">{{ $incomings->count() }} transaksi</div>
                    </td>
                    <td>
                        <div class="s-value">{{ $totalUnitKeluar }}</div>
                        <div class="s-sub">{{ $pengeluarans->count() }} transaksi</div>
                    </td>
                    <td>
                        <div class="s-value">{{ $peminjamans->count() }}</div>
                        <div class="s-sub">
                            {{ $totalUnitDipinjam }} unit{{ $overdueCount > 0 ? ', '.$overdueCount.' terlambat' : '' }}
                        </div>
                    </td>
                    <td>
                        <div class="s-value" style="font-size:12pt">Rp {{ number_format($totalNilaiPO, 0, ',', '.') }}</div>
                        <div class="s-sub">PO berstatus diterima</div>
                    </td>
                    <td>
                        <div class="s-value" style="font-size:12pt">Rp {{ number_format($totalNilaiPOAll, 0, ',', '.') }}</div>
                        <div class="s-sub">{{ $purchaseOrders->count() }} PO dibuat</div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- ══════════════ BAGIAN I: PURCHASE ORDER ══════════════ --}}
    <div class="section">
        <div class="section-num-title">Bagian I — Purchase Order</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:28px">No.</th>
                    <th>Kode PO</th>
                    <th>Nama Supplier</th>
                    <th>Tanggal Order</th>
                    <th>Status</th>
                    <th class="text-right" style="min-width:110px">Nilai (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseOrders as $po)
                @php
                    $poStatusLabel = ['draft'=>'Draft','approved'=>'Disetujui','received'=>'Diterima','cancelled'=>'Dibatalkan'];
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-bold">{{ $po->kode }}</td>
                    <td>{{ $po->supplier->nama }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($po->tanggal_order)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $poStatusLabel[$po->status] ?? $po->status }}</td>
                    <td class="text-right">{{ number_format($po->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr class="no-data"><td colspan="6">— Tidak ada data Purchase Order pada periode ini —</td></tr>
                @endforelse
            </tbody>
            @if($purchaseOrders->count())
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">Jumlah Nilai PO</td>
                    <td class="text-right">Rp {{ number_format($totalNilaiPOAll, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="5" class="text-right">Nilai PO Diterima (Received)</td>
                    <td class="text-right">Rp {{ number_format($totalNilaiPO, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- ══════════════ BAGIAN II: DETAIL BARANG DITERIMA ══════════════ --}}
    <div class="section">
        <div class="section-num-title">Bagian II — Detail Barang Diterima (via Purchase Order)</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:28px">No.</th>
                    <th>Kode PO</th>
                    <th>Supplier</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-center">Jml</th>
                    <th>Sat.</th>
                    <th class="text-right">Harga Satuan (Rp)</th>
                    <th class="text-right">Subtotal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php $rowNo = 1; @endphp
                @forelse($poReceived as $po)
                    @foreach($po->items as $item)
                    <tr>
                        <td class="text-center">{{ $rowNo++ }}</td>
                        <td class="text-bold">{{ $po->kode }}</td>
                        <td>{{ $po->supplier->nama }}</td>
                        <td class="text-bold">{{ $item->barang->nama }}</td>
                        <td>{{ $item->barang->kategori->nama ?? '-' }}</td>
                        <td class="text-center text-bold">{{ $item->jumlah }}</td>
                        <td class="text-center">{{ $item->barang->satuan->nama ?? '-' }}</td>
                        <td class="text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                @empty
                <tr class="no-data"><td colspan="9">— Tidak ada barang diterima via PO pada periode ini —</td></tr>
                @endforelse
            </tbody>
            @if($totalUnitMasuk > 0)
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">Total Unit Diterima:</td>
                    <td class="text-center">{{ $totalUnitMasuk }}</td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- ══════════════ BAGIAN III: PENGELUARAN ══════════════ --}}
    <div class="section">
        <div class="section-num-title">Bagian III — Pengeluaran Barang</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:28px">No.</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Penerima</th>
                    <th>Departemen</th>
                    <th class="text-center">Jml</th>
                    <th>Sat.</th>
                    <th>Alasan</th>
                    <th>Pencatat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengeluarans as $peng)
                @php
                    $alasanLabel = ['habis_pakai'=>'Habis Pakai','rusak'=>'Rusak/Cacat','hilang'=>'Hilang','lainnya'=>'Lainnya'];
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($peng->tanggal)->format('d/m/Y') }}</td>
                    <td class="text-bold">{{ $peng->barang->nama }}</td>
                    <td>{{ $peng->penerima ?? '-' }}</td>
                    <td>{{ $peng->departemen ?? '-' }}</td>
                    <td class="text-center text-bold">{{ $peng->jumlah }}</td>
                    <td class="text-center">{{ $peng->barang->satuan->nama ?? '-' }}</td>
                    <td>{{ $alasanLabel[$peng->alasan] ?? $peng->alasan }}</td>
                    <td>{{ $peng->user->name }}</td>
                </tr>
                @empty
                <tr class="no-data"><td colspan="9">— Tidak ada pengeluaran barang pada periode ini —</td></tr>
                @endforelse
            </tbody>
            @if($pengeluarans->count())
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right">Total Unit Keluar:</td>
                    <td class="text-center">{{ $totalUnitKeluar }}</td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
            @endif
        </table>
        @if($pengeluaranPerAlasan->count())
        <div style="font-size:9pt;margin-top:4px;color:#444">
            <strong>Rekapitulasi alasan:</strong>
            @foreach($pengeluaranPerAlasan as $alasan => $count)
                @php $alasanLabel = ['habis_pakai'=>'Habis Pakai','rusak'=>'Rusak/Cacat','hilang'=>'Hilang','lainnya'=>'Lainnya']; @endphp
                {{ $alasanLabel[$alasan] ?? $alasan }}: {{ $count }} item{{ !$loop->last ? ',' : '' }}
            @endforeach
        </div>
        @endif
    </div>

    {{-- ══════════════ BAGIAN IV: PEMINJAMAN ══════════════ --}}
    <div class="section">
        <div class="section-num-title">
            Bagian IV — Peminjaman Barang
            @if($overdueCount > 0)
                <span style="font-size:9pt;font-weight:400;font-style:italic">({{ $overdueCount }} item melewati batas waktu pengembalian)</span>
            @endif
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:28px">No.</th>
                    <th>Nama Peminjam</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Jml</th>
                    <th>Tgl. Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tgl. Dikembalikan</th>
                    <th>Keperluan</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $statusLabel = ['pending'=>'Menunggu','dipinjam'=>'Dipinjam','dikembalikan'=>'Dikembalikan','rejected'=>'Ditolak'];
                @endphp
                @forelse($peminjamans as $pem)
                @php
                    $isOverdue = $pem->status === 'dipinjam' && \Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->isPast();
                @endphp
                <tr class="{{ $isOverdue ? 'overdue-row' : '' }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $pem->user->name }}</td>
                    <td class="text-bold">{{ $pem->barang->nama }}</td>
                    <td class="text-center">{{ $pem->jumlah }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($pem->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($pem->tanggal_kembali_rencana)->format('d/m/Y') }}{{ $isOverdue ? ' *' : '' }}
                    </td>
                    <td class="text-center">
                        {{ $pem->tanggal_kembali_aktual ? \Carbon\Carbon::parse($pem->tanggal_kembali_aktual)->format('d/m/Y') : '-' }}
                    </td>
                    <td>{{ $pem->keperluan ? \Illuminate\Support\Str::limit($pem->keperluan, 28) : '-' }}</td>
                    <td class="text-center">
                        {{ $statusLabel[$pem->status] ?? $pem->status }}{{ $isOverdue ? ' (Terlambat)' : '' }}
                    </td>
                </tr>
                @empty
                <tr class="no-data"><td colspan="9">— Tidak ada peminjaman pada periode ini —</td></tr>
                @endforelse
            </tbody>
            @if($peminjamans->count())
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right">Total Unit Dipinjam:</td>
                    <td class="text-center">{{ $totalUnitDipinjam }}</td>
                    <td colspan="5"></td>
                </tr>
            </tfoot>
            @endif
        </table>
        @if($overdueCount > 0)
        <div style="font-size:8.5pt;margin-top:3px;font-style:italic;color:#333">
            * Tanda (*) menunjukkan barang yang melewati batas waktu pengembalian dan perlu segera ditindaklanjuti.
        </div>
        @endif
    </div>

    {{-- ══════════════ CATATAN ══════════════ --}}
    <div class="section">
        <div class="section-num-title">Catatan dan Keterangan</div>
        <div style="border:1px solid #000;min-height:40px;padding:8px;font-size:10pt;color:#777;font-style:italic">
            _______________________________________________________________________________________________________________
            _______________________________________________________________________________________________________________
        </div>
    </div>

    {{-- ══════════════ TANDA TANGAN ══════════════ --}}
    <div class="signature-section">
        <div style="font-size:10pt;margin-bottom:10px">
            Demikian laporan ini dibuat dengan sebenar-benarnya untuk dipergunakan sebagaimana mestinya.
        </div>
        <div class="sig-row">
            <div class="signature-block">
                <div class="sig-place-date">{{ now()->isoFormat('D MMMM Y') }}</div>
                <div class="sig-title">Dibuat Oleh,</div>
                <div class="sig-name">{{ auth()->user()->name }}</div>
                <div class="sig-nip">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <div class="signature-block">
                <div class="sig-place-date">&nbsp;</div>
                <div class="sig-title">Mengetahui,</div>
                <div class="sig-name">____________________________</div>
                <div class="sig-nip">Manager / Kepala Bagian</div>
            </div>
            <div class="signature-block">
                <div class="sig-place-date">&nbsp;</div>
                <div class="sig-title">Menyetujui,</div>
                <div class="sig-name">____________________________</div>
                <div class="sig-nip">Direktur / Pimpinan</div>
            </div>
        </div>
    </div>

    {{-- ══════════════ FOOTER DOKUMEN ══════════════ --}}
    <div class="doc-footer">
        <span>LAP/INV/{{ str_pad($bulan, 2, '0', STR_PAD_LEFT) }}/{{ $tahun }} — Inventra Sistem Manajemen Inventaris</span>
        <span>Dicetak otomatis pada {{ now()->format('d/m/Y H:i') }} WIB — Dokumen ini sah tanpa tanda tangan basah jika dicetak dari sistem</span>
    </div>

</div>
</body>
</html>
