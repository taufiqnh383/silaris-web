<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Kas extends Model
{

    protected $fillable = [
        'kode_pengguna',
        'uang_kas',
        'income',
        'pemasukan',
        'pengeluaran',
        'total',
        'uang_real_tunai',
        'uang_real_non_tunai',
        'uang_sisa',
        'keterangan_uang_sisa'
    ];

    protected $table = 'kas';


}
