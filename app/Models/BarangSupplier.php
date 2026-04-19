<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangSupplier extends Model
{
    protected $table = 'barang_suppliers';

    protected $fillable = ['barang_id', 'supplier_id', 'harga_beli', 'is_preferred'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}