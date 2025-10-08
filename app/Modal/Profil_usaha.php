<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Profil_usaha extends Model
{
    //
    // protected $fillable = [
    //     'kode_pengguna', 'kategori_produk', 'kode_produk', 'nama_produk', 'harga_produk', 'gambar_produk', 'diskon', 'varian',
    // ];

    protected $fillable = [
        'kode_usaha',
        'nama',
        'telp',
        'alamat',
        'kota'
    ];

    protected $table = 'profil_usaha';
}
