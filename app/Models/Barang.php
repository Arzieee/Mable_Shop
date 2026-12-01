<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    public function detailpesanan()
    {
        return $this->hasMany('App\Models\detailpesanan', 'barang_id', 'id');
    }
}
