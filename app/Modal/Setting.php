<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    //
    protected $fillable = [
        'kode_pengguna', 'pajak', 'charge'
    ];

    protected $table = 'setting';

}
