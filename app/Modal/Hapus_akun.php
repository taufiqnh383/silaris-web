<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Hapus_akun extends Model
{
    //
    protected $fillable = [
        'kode_pengguna', 'nama_pemilik', 'nama_usaha', 'email', 'telp', 'alasan', 'tgl_nonaktif',
    ];

    protected $table = 'hapus_akun';
}
