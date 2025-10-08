<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Produk;
use App\Modal\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PDF;

class cProduk extends Controller
{

/* controller admin */

public function list_produk(){
    $dataKategori = Kategori::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    $data = Produk::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    return view('kelolaProduk.produk.list_produk')->with(['dataProduk' => $data, 'dataKategori' => $dataKategori]);
}

public function simpan_produk(Request $request){

    // Validasi
    $validator = Validator::make($request->all(), [
        'gambar_produk' => 'nullable|file|mimes:jpeg,png,jpg|max:2048', // Validate file
    ]);
      // Jika validasi gagal
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $produk = new Produk();

    $produk->kategori_produk    = $request->kategori_produk;
    $produk->nama_produk        = $request->nama;
    // $produk->isian1             = $request->isian1;
    // $produk->satuan1            = $request->satuan1;
    // $produk->isian2             = $request->isian2;
    // $produk->satuan2            = $request->satuan2;
    // $produk->isian3             = $request->isian3;
    // $produk->satuan3            = $request->satuan3;
    $produk->harga_produk       = $request->harga;
    $produk->harga_modal        = $request->harga_modal;
    $produk->favorit            = $request->favorit;
    $produk->diskon             = $request->diskon;
    $produk->kode_pengguna      = Auth::user()->user_code;

    $id_terakhir = Produk::max('id');

    $produk->kode_produk      = 'KP-' .Auth::user()->user_code .'-' .($id_terakhir+1);

    if($request->file('gambar_produk')){
        $file       = $request->file('gambar_produk');
        $ekstensi   = '.'.$file->getClientOriginalExtension();
        $filename   = 'GP-' .($id_terakhir+1) .$ekstensi;

        $produk->gambar_produk = $filename;

        // File upload location
        $location = 'storage/produk';

        // Upload file
        $file->move($location,$filename);
    }

    $produk->save();
    return redirect()->back()->withErrors($produk->save())->withInput();

    // return redirect(route('kelola_produk'))->with('success', 'Tambah produk berhasil.');

}

public function ubah_produk(Request $request, $id){
       // Validasi
       $validator = Validator::make($request->all(), [
        'gambar_produk' => 'nullable|file|mimes:jpeg,png,jpg|max:2048', // Validasi gambar
    ]);

    // Jika validasi gagal
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $produk = Produk::find($id); // Ambil produk berdasarkan ID

    $produk->kategori_produk    = $request->kategori_produk;
    $produk->nama_produk        = $request->nama_produk;
    $produk->harga_produk       = $request->harga_produk;
    $produk->harga_modal        = $request->harga_modal;
    $produk->favorit            = $request->favorit;
    $produk->diskon             = $request->diskon;

    // Proses gambar jika ada pengunggahan baru
    if ($request->file('gambar_produk')) {
        $file       = $request->file('gambar_produk');
        $ekstensi   = '.' . $file->getClientOriginalExtension();
        $filename   = 'GP-' . $id . $ekstensi; // Gunakan ID produk saat ini untuk nama file

        $produk->gambar_produk = $filename;

        // File upload location
        $location = 'storage/produk';

        // Upload file
        $file->move($location, $filename);
    }

    $produk->save();

    return redirect()->back()->with('success', 'Berhasil memperbarui produk');
}

public function ubah_produkMakanan(Request $request, $id){
    Produk::whereId($id)->update([
        'kategori_produk'   => $request->kategori_produk,
        'nama_produk'       => $request->nama_produk,
        'harga_produk'      => $request->harga_produk,
        'harga_modal'       => $request->harga_modal,
        'favorit'           => $request->favorit,
        'diskon'            => $request->diskon,
    ]);

    return redirect('/list_makanan')->with('success', 'Berhasil diubah');
}
public function hapus_produk($id){

        Produk::where('id', $id)->delete();

        return redirect()->back()->withInput();
}

public function list_makanan(){
    $data = Produk::where(['kategori_produk', 'Makanan'],['kode_pengguna', Auth::user()->user_code])->orderByDesc('id')->get();
    return view('kelolaProduk.produk.list_makanan')->with(['data' => $data]);
}

public function list_minuman(){
    $data = Produk::where(['kategori_produk', 'Minuman'],['kode_pengguna', Auth::user()->user_code])->orderByDesc('id')->get();
    return view('kelolaProduk.produk.list_minuman')->with(['data' => $data]);
}


}
