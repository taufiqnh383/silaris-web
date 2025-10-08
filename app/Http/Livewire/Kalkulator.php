<?php

namespace App\Http\Livewire;

use App\Modal\Detail_transaksi;
use Livewire\Component;

class Kalkulator extends Component
{

    public $name;

    public function addKalkulator()
    {
        Detail_transaksi::create([
            'kode_transaksi'    => 'K1',
            'kode_pengguna'     => 'KP',
            // 'name'       => $this->name,
            'nama_produk'       => $this->name,
            'gambar_produk'     => 'makanan.png',
            'harga_produk'      => '1000',
            'jml_produk'        => '1',
            'harga_sub'         => '1200',
            'status'            => '0',

        ]);
    }

    public function render()
    {
        return view('livewire.kalkulator');
    }
}
