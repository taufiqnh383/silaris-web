<?php

namespace App\Modal;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    //
    protected $fillable = [
        'nama_kategori',
    ];

    protected $table = 'kategori';
}
