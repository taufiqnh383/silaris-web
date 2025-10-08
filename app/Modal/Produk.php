<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    //
    protected $fillable = [
        'kode_pengguna', 'kategori_produk', 'kode_produk', 'nama_produk', 'isian1', 'satuan1', 'isian2', 'satuan2', 'isian3', 'satuan3', 'harga_produk', 'gambar_produk', 'diskon', 'varian',
    ];

    protected $table = 'produk';

}
