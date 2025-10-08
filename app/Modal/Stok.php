<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    //
    protected $fillable = [
        'tgl_transaksi', 'kode_pengguna', 'kode_transaksi', 'kode_produk', 'qty', 'harga',
    ];

    protected $table = 'stok';
}
