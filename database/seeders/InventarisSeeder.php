<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangSupplier;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class InventarisSeeder extends Seeder
{
    public function run(): void
    {
        // ════════════════════════════════════════
        // SATUAN
        // ════════════════════════════════════════
        $satuans = [
            ['nama' => 'Unit'],
            ['nama' => 'Pcs'],
            ['nama' => 'Buah'],
            ['nama' => 'Rim'],
            ['nama' => 'Lusin'],
            ['nama' => 'Pak'],
            ['nama' => 'Roll'],
            ['nama' => 'Box'],
            ['nama' => 'Set'],
        ];
        foreach ($satuans as $s) {
            Satuan::firstOrCreate(['nama' => $s['nama']]);
        }

        $unit  = Satuan::where('nama', 'Unit')->first();
        $pcs   = Satuan::where('nama', 'Pcs')->first();
        $buah  = Satuan::where('nama', 'Buah')->first();
        $rim   = Satuan::where('nama', 'Rim')->first();
        $lusin = Satuan::where('nama', 'Lusin')->first();
        $pak   = Satuan::where('nama', 'Pak')->first();
        $roll  = Satuan::where('nama', 'Roll')->first();
        $box   = Satuan::where('nama', 'Box')->first();
        $set   = Satuan::where('nama', 'Set')->first();

        // ════════════════════════════════════════
        // KATEGORI
        // ════════════════════════════════════════
        $katIT  = Kategori::firstOrCreate(['nama' => 'Perangkat IT'], ['keterangan' => 'Komputer, laptop, aksesori, jaringan, dan periferal IT']);
        $katAV  = Kategori::firstOrCreate(['nama' => 'Audio Visual'], ['keterangan' => 'Proyektor, screen, speaker, kabel display, HDMI, dll']);
        $katJar = Kategori::firstOrCreate(['nama' => 'Jaringan & Kabel'], ['keterangan' => 'Router, switch, kabel LAN, patch panel, dan perangkat jaringan']);
        $katATK = Kategori::firstOrCreate(['nama' => 'ATK'], ['keterangan' => 'Alat Tulis Kantor seperti kertas, pulpen, tinta, dll']);
        $katFur = Kategori::firstOrCreate(['nama' => 'Furnitur & Lainnya'], ['keterangan' => 'Rak, kursi, meja, dan perlengkapan kantor']);

        // ════════════════════════════════════════
        // SUPPLIER
        // ════════════════════════════════════════
        $suppliers = [
            [
                'kode'       => 'SUP-001',
                'nama'       => 'PT. Datascrip Indonesia',
                'telepon'    => '021-3920044',
                'email'      => 'sales@datascrip.co.id',
                'alamat'     => 'Jl. Raden Saleh No. 1-3, Jakarta Pusat',
                'keterangan' => 'Distributor resmi printer, tinta, dan alat tulis kantor',
            ],
            [
                'kode'       => 'SUP-002',
                'nama'       => 'PT. Synnex Metrodata Indonesia',
                'telepon'    => '021-2985-8888',
                'email'      => 'info@synnexmetrodata.com',
                'alamat'     => 'Wisma Metropolitan II Lt. 15, Jakarta Selatan',
                'keterangan' => 'Distributor resmi IT — Lenovo, HP, Dell, Cisco, Logitech',
            ],
            [
                'kode'       => 'SUP-003',
                'nama'       => 'PT. Erafone Artha Retailindo',
                'telepon'    => '021-30016888',
                'email'      => 'b2b@erafone.com',
                'alamat'     => 'ITC Roxy Mas Blok E2, Jakarta Barat',
                'keterangan' => 'Retail IT devices dan aksesori elektronik',
            ],
            [
                'kode'       => 'SUP-004',
                'nama'       => 'UD. Maju Jaya Office Supply',
                'telepon'    => '022-4210987',
                'email'      => 'order@majujayaoffice.co.id',
                'alamat'     => 'Jl. Sudirman No. 45, Bandung',
                'keterangan' => 'Supplier ATK, kertas, dan perlengkapan kantor',
            ],
            [
                'kode'       => 'SUP-005',
                'nama'       => 'PT. Epson Indonesia',
                'telepon'    => '021-572-2232',
                'email'      => 'sales@epson.co.id',
                'alamat'     => 'Wisma Keiai Lt. 15, Jakarta Pusat',
                'keterangan' => 'Distributor resmi printer & proyektor Epson',
            ],
        ];

        $supplierModels = [];
        foreach ($suppliers as $s) {
            $supplierModels[$s['kode']] = Supplier::firstOrCreate(
                ['kode' => $s['kode']],
                $s
            );
        }

        // ════════════════════════════════════════
        // BARANG — Perangkat IT
        // ════════════════════════════════════════
        $barangIT = [
            ['kode'=>'IT-001', 'nama'=>'Laptop Lenovo ThinkPad E14 Gen 5',       'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>8,  'min'=>2, 'lokasi'=>'Gudang IT - Rak A1', 'keterangan'=>'Intel Core i5 Gen 13, RAM 16GB, SSD 512GB'],
            ['kode'=>'IT-002', 'nama'=>'Laptop HP ProBook 450 G10',               'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>5,  'min'=>2, 'lokasi'=>'Gudang IT - Rak A1', 'keterangan'=>'Intel Core i7, RAM 16GB, SSD 512GB'],
            ['kode'=>'IT-003', 'nama'=>'Desktop PC Dell OptiPlex 3000',           'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>4,  'min'=>1, 'lokasi'=>'Gudang IT - Rak A2', 'keterangan'=>'Intel Core i5, RAM 8GB, HDD 1TB'],
            ['kode'=>'IT-004', 'nama'=>'Monitor LG 24" IPS Full HD',              'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang IT - Rak B1', 'keterangan'=>'24MK400H-B, HDMI & VGA'],
            ['kode'=>'IT-005', 'nama'=>'Keyboard Logitech MK270 Wireless',        'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>15, 'min'=>5, 'lokasi'=>'Gudang IT - Rak B2', 'keterangan'=>'Paket keyboard + mouse wireless'],
            ['kode'=>'IT-006', 'nama'=>'Mouse Logitech M331 Silent Plus',         'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>20, 'min'=>5, 'lokasi'=>'Gudang IT - Rak B2', 'keterangan'=>'Mouse silent wireless, 3 tombol'],
            ['kode'=>'IT-007', 'nama'=>'Keyboard Mechanical Rexus Daxa M71 RGB',  'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>6,  'min'=>2, 'lokasi'=>'Gudang IT - Rak B2', 'keterangan'=>'Mechanical TKL, switch blue'],
            ['kode'=>'IT-008', 'nama'=>'USB Hub 4 Port Orico',                    'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>12, 'min'=>3, 'lokasi'=>'Gudang IT - Rak C1', 'keterangan'=>'USB 3.0, 4 port, kabel 30cm'],
            ['kode'=>'IT-009', 'nama'=>'Flashdisk SanDisk Ultra 32GB',            'satuan'=>$pcs,   'kategori'=>$katIT,  'stok'=>25, 'min'=>5, 'lokasi'=>'Gudang IT - Rak C1', 'keterangan'=>'USB 3.0, kecepatan baca 100MB/s'],
            ['kode'=>'IT-010', 'nama'=>'Flashdisk SanDisk Ultra 64GB',            'satuan'=>$pcs,   'kategori'=>$katIT,  'stok'=>15, 'min'=>5, 'lokasi'=>'Gudang IT - Rak C1', 'keterangan'=>'USB 3.0, kecepatan baca 100MB/s'],
            ['kode'=>'IT-011', 'nama'=>'Printer Canon PIXMA G2020',               'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>3,  'min'=>1, 'lokasi'=>'Gudang IT - Rak A3', 'keterangan'=>'Printer inkjet tanki, cetak warna'],
            ['kode'=>'IT-012', 'nama'=>'Printer Epson L3210 Multifunction',       'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>4,  'min'=>1, 'lokasi'=>'Gudang IT - Rak A3', 'keterangan'=>'Print, scan, copy, ink tank'],
            ['kode'=>'IT-013', 'nama'=>'Tinta Epson 003 Hitam',                   'satuan'=>$buah,  'kategori'=>$katIT,  'stok'=>20, 'min'=>5, 'lokasi'=>'Gudang IT - Rak C2', 'keterangan'=>'Tinta original untuk L3110, L3210, dll'],
            ['kode'=>'IT-014', 'nama'=>'Tinta Epson 003 Set Warna (C/M/Y/K)',     'satuan'=>$set,   'kategori'=>$katIT,  'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang IT - Rak C2', 'keterangan'=>'Satu set 4 warna original'],
            ['kode'=>'IT-015', 'nama'=>'Webcam Logitech C920 HD Pro',             'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>7,  'min'=>2, 'lokasi'=>'Gudang IT - Rak B3', 'keterangan'=>'Full HD 1080p, autofokus, built-in mic'],
            ['kode'=>'IT-016', 'nama'=>'Headset Jabra Evolve 20 SE',              'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>8,  'min'=>2, 'lokasi'=>'Gudang IT - Rak B3', 'keterangan'=>'Headset mono USB, noise cancelling'],
            ['kode'=>'IT-017', 'nama'=>'Power Strip Panasonic 4 Stop Kontak',     'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang IT - Rak C3', 'keterangan'=>'4 stop kontak + 2 USB, kabel 3m'],
            ['kode'=>'IT-018', 'nama'=>'UPS APC BX650LI 650VA',                   'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>5,  'min'=>1, 'lokasi'=>'Gudang IT - Rak A4', 'keterangan'=>'UPS 650VA/360W, 4 outlet'],
            ['kode'=>'IT-019', 'nama'=>'SSD External WD My Passport 1TB',         'satuan'=>$unit,  'kategori'=>$katIT,  'stok'=>6,  'min'=>2, 'lokasi'=>'Gudang IT - Rak C1', 'keterangan'=>'USB 3.0, portable, enkripsi hardware'],
            ['kode'=>'IT-020', 'nama'=>'RAM DDR4 8GB Corsair Vengeance',          'satuan'=>$pcs,   'kategori'=>$katIT,  'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang IT - Rak C2', 'keterangan'=>'DDR4 3200MHz, modul SO-DIMM'],
        ];

        // ════════════════════════════════════════
        // BARANG — Audio Visual
        // ════════════════════════════════════════
        $barangAV = [
            ['kode'=>'AV-001', 'nama'=>'Proyektor Epson EB-X49 XGA',             'satuan'=>$unit,  'kategori'=>$katAV,  'stok'=>4,  'min'=>1, 'lokasi'=>'Gudang AV - Rak A1', 'keterangan'=>'3600 ANSI lumens, XGA 1024x768, HDMI+VGA'],
            ['kode'=>'AV-002', 'nama'=>'Proyektor Benq MW550 WXGA',              'satuan'=>$unit,  'kategori'=>$katAV,  'stok'=>3,  'min'=>1, 'lokasi'=>'Gudang AV - Rak A1', 'keterangan'=>'3600 lumens, WXGA 1280x800'],
            ['kode'=>'AV-003', 'nama'=>'Layar Proyektor 100" Tripod',            'satuan'=>$unit,  'kategori'=>$katAV,  'stok'=>3,  'min'=>1, 'lokasi'=>'Gudang AV - Rak A2', 'keterangan'=>'100 inch, rasio 4:3, portable tripod'],
            ['kode'=>'AV-004', 'nama'=>'Kabel HDMI 2.0 Unitek 5m',              'satuan'=>$buah,  'kategori'=>$katAV,  'stok'=>15, 'min'=>4, 'lokasi'=>'Gudang AV - Rak B1', 'keterangan'=>'HDMI 2.0, 4K@60Hz, panjang 5 meter'],
            ['kode'=>'AV-005', 'nama'=>'Kabel HDMI 2.0 Unitek 10m',             'satuan'=>$buah,  'kategori'=>$katAV,  'stok'=>8,  'min'=>2, 'lokasi'=>'Gudang AV - Rak B1', 'keterangan'=>'HDMI 2.0, 4K@30Hz, panjang 10 meter'],
            ['kode'=>'AV-006', 'nama'=>'Adaptor HDMI to VGA Ugreen',            'satuan'=>$buah,  'kategori'=>$katAV,  'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang AV - Rak B2', 'keterangan'=>'Converter HDMI male to VGA female, 1080p'],
            ['kode'=>'AV-007', 'nama'=>'Adaptor USB-C to HDMI Ugreen',          'satuan'=>$buah,  'kategori'=>$katAV,  'stok'=>8,  'min'=>3, 'lokasi'=>'Gudang AV - Rak B2', 'keterangan'=>'USB-C to HDMI 4K@60Hz, thunderbolt compatible'],
            ['kode'=>'AV-008', 'nama'=>'HDMI Splitter 1x4 Orico',               'satuan'=>$unit,  'kategori'=>$katAV,  'stok'=>4,  'min'=>1, 'lokasi'=>'Gudang AV - Rak B3', 'keterangan'=>'1 input ke 4 output HDMI, 4K support'],
            ['kode'=>'AV-009', 'nama'=>'Speaker Aktif Edifier R1280T',           'satuan'=>$unit,  'kategori'=>$katAV,  'stok'=>3,  'min'=>1, 'lokasi'=>'Gudang AV - Rak A3', 'keterangan'=>'Bookshelf speaker 2.0, RCA input, 42W RMS'],
            ['kode'=>'AV-010', 'nama'=>'Wireless Presentation Logitech Spotlight','satuan'=>$unit, 'kategori'=>$katAV,  'stok'=>5,  'min'=>2, 'lokasi'=>'Gudang AV - Rak B4', 'keterangan'=>'Wireless presenter, USB bluetooth receiver'],
        ];

        // ════════════════════════════════════════
        // BARANG — Jaringan & Kabel
        // ════════════════════════════════════════
        $barangJar = [
            ['kode'=>'JR-001', 'nama'=>'Router WiFi TP-Link Archer C6',          'satuan'=>$unit,  'kategori'=>$katJar, 'stok'=>5,  'min'=>1, 'lokasi'=>'Gudang IT - Rak D1', 'keterangan'=>'AC1200, dual band, 4 antena, MU-MIMO'],
            ['kode'=>'JR-002', 'nama'=>'Switch TP-Link TL-SG108 8-Port Gigabit', 'satuan'=>$unit,  'kategori'=>$katJar, 'stok'=>6,  'min'=>2, 'lokasi'=>'Gudang IT - Rak D1', 'keterangan'=>'8 port gigabit unmanaged switch'],
            ['kode'=>'JR-003', 'nama'=>'Kabel LAN CAT6 UTP Belden (per meter)',  'satuan'=>$pcs,   'kategori'=>$katJar, 'stok'=>200,'min'=>50,'lokasi'=>'Gudang IT - Rak D2', 'keterangan'=>'CAT6 UTP solid, 23AWG, 250MHz'],
            ['kode'=>'JR-004', 'nama'=>'Konektor RJ45 CAT6 AMP (isi 100)',       'satuan'=>$box,   'kategori'=>$katJar, 'stok'=>5,  'min'=>1, 'lokasi'=>'Gudang IT - Rak D2', 'keterangan'=>'RJ45 gold-plated, untuk kabel CAT6'],
            ['kode'=>'JR-005', 'nama'=>'Patch Panel 24 Port CAT6',               'satuan'=>$unit,  'kategori'=>$katJar, 'stok'=>3,  'min'=>1, 'lokasi'=>'Gudang IT - Rak D3', 'keterangan'=>'24 port, 1U rack mount, CAT6 UTP'],
            ['kode'=>'JR-006', 'nama'=>'Access Point Ubiquiti UniFi U6 Lite',    'satuan'=>$unit,  'kategori'=>$katJar, 'stok'=>4,  'min'=>1, 'lokasi'=>'Gudang IT - Rak D1', 'keterangan'=>'WiFi 6, dual band, PoE+ 802.3af'],
            ['kode'=>'JR-007', 'nama'=>'Crimping Tool Pro RJ45',                 'satuan'=>$unit,  'kategori'=>$katJar, 'stok'=>4,  'min'=>1, 'lokasi'=>'Gudang IT - Rak D4', 'keterangan'=>'Tang crimping profesional untuk RJ45/RJ11'],
        ];

        // ════════════════════════════════════════
        // BARANG — ATK
        // ════════════════════════════════════════
        $barangATK = [
            ['kode'=>'ATK-001', 'nama'=>'Kertas HVS A4 80gr Sinar Dunia',        'satuan'=>$rim,   'kategori'=>$katATK, 'stok'=>50, 'min'=>10,'lokasi'=>'Gudang ATK - Rak A1', 'keterangan'=>'500 lembar/rim, brightness 90%'],
            ['kode'=>'ATK-002', 'nama'=>'Kertas HVS F4 80gr Sinar Dunia',        'satuan'=>$rim,   'kategori'=>$katATK, 'stok'=>30, 'min'=>5, 'lokasi'=>'Gudang ATK - Rak A1', 'keterangan'=>'500 lembar/rim, folio, brightness 90%'],
            ['kode'=>'ATK-003', 'nama'=>'Pulpen Pilot G-2 Hitam 0.7mm',          'satuan'=>$lusin, 'kategori'=>$katATK, 'stok'=>20, 'min'=>5, 'lokasi'=>'Gudang ATK - Rak B1', 'keterangan'=>'Gel pen, refillable, grip ergonomis'],
            ['kode'=>'ATK-004', 'nama'=>'Pulpen Faster C500 Hitam (isi 12)',      'satuan'=>$box,   'kategori'=>$katATK, 'stok'=>15, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B1', 'keterangan'=>'Ballpoint 0.5mm, tinta cepat kering'],
            ['kode'=>'ATK-005', 'nama'=>'Spidol Whiteboard JOYKO WB-1 Set',      'satuan'=>$set,   'kategori'=>$katATK, 'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B2', 'keterangan'=>'4 warna: hitam, merah, biru, hijau'],
            ['kode'=>'ATK-006', 'nama'=>'Marker Permanent Snowman (12 pcs)',      'satuan'=>$box,   'kategori'=>$katATK, 'stok'=>8,  'min'=>2, 'lokasi'=>'Gudang ATK - Rak B2', 'keterangan'=>'Permanent marker hitam, chisel tip'],
            ['kode'=>'ATK-007', 'nama'=>'Map Plastik Mika Clear A4',             'satuan'=>$pak,   'kategori'=>$katATK, 'stok'=>20, 'min'=>5, 'lokasi'=>'Gudang ATK - Rak C1', 'keterangan'=>'50 lembar/pak, tebal 0.12mm'],
            ['kode'=>'ATK-008', 'nama'=>'Ordner Bantex A4 7cm',                  'satuan'=>$buah,  'kategori'=>$katATK, 'stok'=>30, 'min'=>8, 'lokasi'=>'Gudang ATK - Rak C1', 'keterangan'=>'Ring binder A4, kapasitas 700 lembar'],
            ['kode'=>'ATK-009', 'nama'=>'Stapler Kangaro DS-23S17',              'satuan'=>$buah,  'kategori'=>$katATK, 'stok'=>8,  'min'=>2, 'lokasi'=>'Gudang ATK - Rak B3', 'keterangan'=>'Heavy duty, 25 lembar, isi staples no. 23/17'],
            ['kode'=>'ATK-010', 'nama'=>'Staples No. 10 Kangaro (isi 1000)',     'satuan'=>$box,   'kategori'=>$katATK, 'stok'=>20, 'min'=>5, 'lokasi'=>'Gudang ATK - Rak B3', 'keterangan'=>'Staples kecil untuk stapler mini'],
            ['kode'=>'ATK-011', 'nama'=>'Staples No. 23/17 Kangaro (isi 1000)',  'satuan'=>$box,   'kategori'=>$katATK, 'stok'=>15, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B3', 'keterangan'=>'Staples besar untuk heavy duty stapler'],
            ['kode'=>'ATK-012', 'nama'=>'Penggaris Besi 30cm',                   'satuan'=>$buah,  'kategori'=>$katATK, 'stok'=>12, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B4', 'keterangan'=>'Penggaris antikorosi, 30cm'],
            ['kode'=>'ATK-013', 'nama'=>'Cutter Joyko L-500 Large',              'satuan'=>$buah,  'kategori'=>$katATK, 'stok'=>10, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B4', 'keterangan'=>'Cutter besar, lock slider, isi ulang'],
            ['kode'=>'ATK-014', 'nama'=>'Kertas Post-it 3M 76x76mm (100 lembar)','satuan'=>$pak,   'kategori'=>$katATK, 'stok'=>15, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak A2', 'keterangan'=>'Sticky note kuning, 100 lbr/pak, reposable'],
            ['kode'=>'ATK-015', 'nama'=>'Amplop Putih A5 Doli (isi 100)',        'satuan'=>$box,   'kategori'=>$katATK, 'stok'=>10, 'min'=>2, 'lokasi'=>'Gudang ATK - Rak C2', 'keterangan'=>'Amplop surat A5, putih polos, gum'],
            ['kode'=>'ATK-016', 'nama'=>'Tipe-X Cair Snowman BF-02',             'satuan'=>$buah,  'kategori'=>$katATK, 'stok'=>15, 'min'=>5, 'lokasi'=>'Gudang ATK - Rak B1', 'keterangan'=>'Correction fluid 20ml, cepat kering'],
            ['kode'=>'ATK-017', 'nama'=>'Lem Kertas Fox UHU Stick 21g',          'satuan'=>$buah,  'kategori'=>$katATK, 'stok'=>12, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B4', 'keterangan'=>'Glue stick washable, 21g'],
            ['kode'=>'ATK-018', 'nama'=>'Buku Tulis 40 Lembar Sidu',             'satuan'=>$lusin, 'kategori'=>$katATK, 'stok'=>10, 'min'=>2, 'lokasi'=>'Gudang ATK - Rak A2', 'keterangan'=>'Buku tulis bergaris, 40 lbr, A5'],
            ['kode'=>'ATK-019', 'nama'=>'Klip Kertas Besar (isi 12) Joyko',      'satuan'=>$box,   'kategori'=>$katATK, 'stok'=>20, 'min'=>5, 'lokasi'=>'Gudang ATK - Rak B5', 'keterangan'=>'Binder clip 51mm, heavy duty'],
            ['kode'=>'ATK-020', 'nama'=>'Selotip Transparan OPP 48mm x 100m',    'satuan'=>$roll,  'kategori'=>$katATK, 'stok'=>15, 'min'=>3, 'lokasi'=>'Gudang ATK - Rak B5', 'keterangan'=>'Clear tape, 48mm x 100m, roll besar'],
        ];

        // Insert semua barang
        $allBarang = array_merge($barangIT, $barangAV, $barangJar, $barangATK);
        $barangModels = [];
        foreach ($allBarang as $b) {
            $model = Barang::firstOrCreate(
                ['kode' => $b['kode']],
                [
                    'nama'         => $b['nama'],
                    'kategori_id'  => $b['kategori']->id,
                    'satuan_id'    => $b['satuan']->id,
                    'stok'         => $b['stok'],
                    'stok_minimum' => $b['min'],
                    'lokasi'       => $b['lokasi'],
                    'keterangan'   => $b['keterangan'],
                ]
            );
            $barangModels[$b['kode']] = $model;
        }

        // ════════════════════════════════════════
        // BARANG-SUPPLIER (relasi harga beli)
        // ════════════════════════════════════════
        $relations = [
            // IT items — Synnex Metrodata (SUP-002)
            ['barang' => 'IT-001', 'supplier' => 'SUP-002', 'harga' => 8500000,  'preferred' => true],
            ['barang' => 'IT-002', 'supplier' => 'SUP-002', 'harga' => 9200000,  'preferred' => true],
            ['barang' => 'IT-003', 'supplier' => 'SUP-002', 'harga' => 5800000,  'preferred' => true],
            ['barang' => 'IT-004', 'supplier' => 'SUP-002', 'harga' => 1850000,  'preferred' => true],
            ['barang' => 'IT-005', 'supplier' => 'SUP-002', 'harga' => 350000,   'preferred' => true],
            ['barang' => 'IT-006', 'supplier' => 'SUP-002', 'harga' => 180000,   'preferred' => true],
            ['barang' => 'IT-007', 'supplier' => 'SUP-003', 'harga' => 620000,   'preferred' => true],
            ['barang' => 'IT-008', 'supplier' => 'SUP-003', 'harga' => 145000,   'preferred' => true],
            ['barang' => 'IT-009', 'supplier' => 'SUP-003', 'harga' => 125000,   'preferred' => true],
            ['barang' => 'IT-010', 'supplier' => 'SUP-003', 'harga' => 185000,   'preferred' => true],
            ['barang' => 'IT-011', 'supplier' => 'SUP-001', 'harga' => 890000,   'preferred' => true],
            ['barang' => 'IT-012', 'supplier' => 'SUP-005', 'harga' => 1250000,  'preferred' => true],
            ['barang' => 'IT-013', 'supplier' => 'SUP-005', 'harga' => 58000,    'preferred' => true],
            ['barang' => 'IT-014', 'supplier' => 'SUP-005', 'harga' => 195000,   'preferred' => true],
            ['barang' => 'IT-015', 'supplier' => 'SUP-002', 'harga' => 1150000,  'preferred' => true],
            ['barang' => 'IT-016', 'supplier' => 'SUP-002', 'harga' => 720000,   'preferred' => true],
            ['barang' => 'IT-017', 'supplier' => 'SUP-003', 'harga' => 95000,    'preferred' => true],
            ['barang' => 'IT-018', 'supplier' => 'SUP-002', 'harga' => 980000,   'preferred' => true],
            ['barang' => 'IT-019', 'supplier' => 'SUP-003', 'harga' => 850000,   'preferred' => true],
            ['barang' => 'IT-020', 'supplier' => 'SUP-002', 'harga' => 320000,   'preferred' => true],
            // AV items — Epson / Synnex
            ['barang' => 'AV-001', 'supplier' => 'SUP-005', 'harga' => 5500000,  'preferred' => true],
            ['barang' => 'AV-002', 'supplier' => 'SUP-002', 'harga' => 5200000,  'preferred' => true],
            ['barang' => 'AV-003', 'supplier' => 'SUP-003', 'harga' => 650000,   'preferred' => true],
            ['barang' => 'AV-004', 'supplier' => 'SUP-003', 'harga' => 95000,    'preferred' => true],
            ['barang' => 'AV-005', 'supplier' => 'SUP-003', 'harga' => 145000,   'preferred' => true],
            ['barang' => 'AV-006', 'supplier' => 'SUP-003', 'harga' => 85000,    'preferred' => true],
            ['barang' => 'AV-007', 'supplier' => 'SUP-003', 'harga' => 120000,   'preferred' => true],
            ['barang' => 'AV-008', 'supplier' => 'SUP-003', 'harga' => 225000,   'preferred' => true],
            ['barang' => 'AV-009', 'supplier' => 'SUP-003', 'harga' => 680000,   'preferred' => true],
            ['barang' => 'AV-010', 'supplier' => 'SUP-002', 'harga' => 1250000,  'preferred' => true],
            // Jaringan
            ['barang' => 'JR-001', 'supplier' => 'SUP-002', 'harga' => 380000,   'preferred' => true],
            ['barang' => 'JR-002', 'supplier' => 'SUP-002', 'harga' => 280000,   'preferred' => true],
            ['barang' => 'JR-003', 'supplier' => 'SUP-002', 'harga' => 8500,     'preferred' => true],
            ['barang' => 'JR-004', 'supplier' => 'SUP-002', 'harga' => 125000,   'preferred' => true],
            ['barang' => 'JR-005', 'supplier' => 'SUP-002', 'harga' => 450000,   'preferred' => true],
            ['barang' => 'JR-006', 'supplier' => 'SUP-002', 'harga' => 1350000,  'preferred' => true],
            ['barang' => 'JR-007', 'supplier' => 'SUP-003', 'harga' => 75000,    'preferred' => true],
            // ATK — Datascrip & Maju Jaya
            ['barang' => 'ATK-001', 'supplier' => 'SUP-004', 'harga' => 52000,   'preferred' => true],
            ['barang' => 'ATK-002', 'supplier' => 'SUP-004', 'harga' => 55000,   'preferred' => true],
            ['barang' => 'ATK-003', 'supplier' => 'SUP-004', 'harga' => 85000,   'preferred' => true],
            ['barang' => 'ATK-004', 'supplier' => 'SUP-004', 'harga' => 48000,   'preferred' => true],
            ['barang' => 'ATK-005', 'supplier' => 'SUP-001', 'harga' => 45000,   'preferred' => true],
            ['barang' => 'ATK-006', 'supplier' => 'SUP-001', 'harga' => 38000,   'preferred' => true],
            ['barang' => 'ATK-007', 'supplier' => 'SUP-004', 'harga' => 22000,   'preferred' => true],
            ['barang' => 'ATK-008', 'supplier' => 'SUP-004', 'harga' => 28000,   'preferred' => true],
            ['barang' => 'ATK-009', 'supplier' => 'SUP-001', 'harga' => 65000,   'preferred' => true],
            ['barang' => 'ATK-010', 'supplier' => 'SUP-004', 'harga' => 12000,   'preferred' => true],
            ['barang' => 'ATK-011', 'supplier' => 'SUP-004', 'harga' => 18000,   'preferred' => true],
            ['barang' => 'ATK-012', 'supplier' => 'SUP-004', 'harga' => 15000,   'preferred' => true],
            ['barang' => 'ATK-013', 'supplier' => 'SUP-004', 'harga' => 22000,   'preferred' => true],
            ['barang' => 'ATK-014', 'supplier' => 'SUP-001', 'harga' => 35000,   'preferred' => true],
            ['barang' => 'ATK-015', 'supplier' => 'SUP-004', 'harga' => 32000,   'preferred' => true],
            ['barang' => 'ATK-016', 'supplier' => 'SUP-001', 'harga' => 12000,   'preferred' => true],
            ['barang' => 'ATK-017', 'supplier' => 'SUP-004', 'harga' => 18000,   'preferred' => true],
            ['barang' => 'ATK-018', 'supplier' => 'SUP-004', 'harga' => 25000,   'preferred' => true],
            ['barang' => 'ATK-019', 'supplier' => 'SUP-004', 'harga' => 14000,   'preferred' => true],
            ['barang' => 'ATK-020', 'supplier' => 'SUP-004', 'harga' => 28000,   'preferred' => true],
        ];

        foreach ($relations as $rel) {
            $barang   = $barangModels[$rel['barang']] ?? null;
            $supplier = $supplierModels[$rel['supplier']] ?? null;
            if (!$barang || !$supplier) continue;

            // Cek apakah relasi sudah ada
            $exists = \DB::table('barang_suppliers')
                ->where('barang_id', $barang->id)
                ->where('supplier_id', $supplier->id)
                ->exists();

            if (!$exists) {
                \DB::table('barang_suppliers')->insert([
                    'barang_id'    => $barang->id,
                    'supplier_id'  => $supplier->id,
                    'harga_beli'   => $rel['harga'],
                    'is_preferred' => $rel['preferred'],
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        }

        $this->command->info('✅ Seeder inventaris selesai: ' . count($allBarang) . ' barang, 5 supplier, ' . count($relations) . ' relasi harga.');
    }
}
