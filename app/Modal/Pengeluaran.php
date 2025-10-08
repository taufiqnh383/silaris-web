<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{

    protected $fillable = [
        'kode_pengguna',
        'kas_id',
        'jumlah',
        'keterangan'
    ];

    protected $table = 'pengeluaran_kas';


}
