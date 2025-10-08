<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Bahan_baku extends Model
{
    //
    protected $fillable = [
        'tgl_transaksi', 'nama',  'jumlah1', 'satuan1', 'jumlah2', 'satuan2', 'jumlah3', 'satuan3', 'jumlah', 'harga', 'satuan', 'status'
    ];

    protected $table = 'bahan_baku';
}
