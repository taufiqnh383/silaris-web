<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    protected $fillable = [
        'kode_pengguna',
        'kode_satuan',
        'nama_satuan'
    ];

    protected $table = 'satuan';
}
