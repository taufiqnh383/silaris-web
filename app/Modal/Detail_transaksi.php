<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Detail_transaksi extends Model
{
    //
    protected $fillable = [
        'kode_transaksi', 'kode_pengguna', 'nama_produk', 'gambar_produk', 'harga_produk', 'jml_produk', 'harga_sub', 'status',
    ];

    protected $table = 'detail_transaksi';

}
