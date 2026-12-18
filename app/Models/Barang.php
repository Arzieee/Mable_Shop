<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'harga',
        'stok',
    ];

    public function detailpesanan()
    {
        return $this->hasMany('App\Models\detailpesanan', 'barang_id', 'id');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'barang_id');
    }
}
