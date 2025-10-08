<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    //
    protected $fillable = [
        'kode_transaksi', 'kode_pengguna', 'jml_item', 'total_bayar', 'pajak','service_charge','nama_pengguna',
    ];

    protected $table = 'transaksi';
}
