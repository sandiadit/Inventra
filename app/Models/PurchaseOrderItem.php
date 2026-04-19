<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'barang_id',
        'harga_satuan',
        'jumlah',
        'subtotal'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}