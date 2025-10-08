<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Riwayat_kalkulator extends Model
{
    //
    protected $fillable = [
        'kode_pengguna',
        'operasi',
        'hasil'
    ];

    protected $table = 'riwayat_kalkulator';
}
