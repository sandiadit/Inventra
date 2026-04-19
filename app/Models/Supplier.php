<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['kode', 'nama', 'telepon', 'email', 'alamat', 'keterangan'];

    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'barang_suppliers')
            ->withPivot('id', 'harga_beli', 'is_preferred')
            ->withTimestamps();
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}