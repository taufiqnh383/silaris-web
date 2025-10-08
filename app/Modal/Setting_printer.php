<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Setting_printer extends Model
{
    //
    protected $fillable = [
        'kode_pengguna', 'nama_printer', 'alamat_address', 'ukuran_kertas'
    ];

    protected $table = 'print_settings';

}
