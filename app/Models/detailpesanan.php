<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detailpesanan extends Model
{
    public function Barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id');
    }
    public function pesanan()
    {
        return $this->belongsTo('App\Models\pesanan', 'pesanan_id', 'id');
    }
}
