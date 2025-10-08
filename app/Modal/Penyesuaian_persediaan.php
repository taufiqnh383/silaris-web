<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Penyesuaian_persediaan extends Model
{
    //
    protected $fillable = [
        'kode_pengguna', 'bulan', 'tahun', 'persediaan_awal', 'persediaan_akhir',
    ];

    protected $table = 'penyesuaian_persediaan';
}
