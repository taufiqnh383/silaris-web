<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Kategori;
use App\Modal\Produk;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;

class cKategori extends Controller
{

/* controller admin */
public function list_kategori(){
    $data = Kategori::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    return view('kelolaProduk.kategori.list_kategori')->with(['dataKategori' => $data]);
}

public function simpan_kategori(Request $request){
    $kategori = new Kategori();

    $kategori->nama_kategori = $request->nama_kategori;
    $kategori->kode_pengguna = Auth::user()->user_code;

    $kategori->save();
    // return redirect()->back()->withErrors($kategori->save())->withInput();

    return redirect(route('list_kategori'))->with('success', 'Tambah kategori berhasil.');

}

public function ubah_kategori(Request $request){
    $id = $request->id;
    $cekKategori = Kategori::where('id', $id)->get();

    $data = [];
    foreach($cekKategori as $vKategori){
        $kategoriAwal = $vKategori->nama_kategori;

        $cekProduk = Produk::where('kategori_produk', $kategoriAwal)->get();
        foreach($cekProduk as $vProduk){

            $cekId = $vProduk->id;
            $data[] =[
                'id' => $cekId,
            ];

            Produk::whereId($cekId)->update([
                'kategori_produk'   => $request->nama_kategori,
            ]);

        }
    }

    Kategori::whereId($id)->update([
        'nama_kategori'   => $request->nama_kategori,
    ]);

    return redirect()->back()->withInput();
}
public function hapus_kategori($id){

    Kategori::where('id', $id)->delete();

    return redirect()->back()->withInput();
}

}
