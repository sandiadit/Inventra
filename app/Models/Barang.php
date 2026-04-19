<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Incoming;
use App\Models\Pengeluaran;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'kategori_id',
        'satuan_id',
        'stok',
        'stok_minimum',
        'lokasi',
        'keterangan'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class);
    }
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'barang_suppliers')
            ->withPivot('id', 'harga_beli', 'is_preferred')
            ->withTimestamps();
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
    public function incomings()
    {
        return $this->hasMany(Incoming::class);
    }

    public function pengeluarans()
    {
        return $this->hasMany(Pengeluaran::class);
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}