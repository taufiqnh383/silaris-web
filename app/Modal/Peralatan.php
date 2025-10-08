<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    //
    protected $fillable = [
        'kode_pengguna', 'nama_barang', 'jumlah', 'harga_beli', 'tgl_beli',
    ];

    protected $table = 'peralatan';

}
