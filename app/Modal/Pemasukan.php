<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{

    protected $fillable = [
        'kode_pengguna',
        'kas_id',
        'jumlah',
        'keterangan'
    ];

    protected $table = 'pemasukan_kas';


}
