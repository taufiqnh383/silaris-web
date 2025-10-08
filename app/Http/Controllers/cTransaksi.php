<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Produk;
use App\Modal\Kategori;
use App\Modal\Detail_transaksi;
use App\Modal\Profil_usaha;
use App\Modal\Setting;
use App\Modal\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;

class cTransaksi extends Controller
{

/* controller admin */

public function list_produk(){
    $dataKategori   = Kategori::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    $data           = Produk::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    $dataDT         = Detail_transaksi::where('kode_pengguna', Auth::user()->user_code)->where('status', '0')->orderByDesc('id')->get();
    // Ambil pajak dari setting berdasarkan role admin
    $pajakk = Setting::where('role', 'ADMIN')
    ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
    ->select('setting.pajak')
    ->first();

    // Jika data tidak ditemukan, set nilai pajak ke 0
    $pajak = $pajakk ? ($pajakk->pajak / 100) : 0;  // Konversi ke persentase atau 0

    // Ambil service charge berdasarkan kode pengguna saat ini
    $chargee = Setting::where('kode_pengguna', Auth::user()->user_code)->first();

    // Jika data tidak ditemukan, set nilai service charge ke 0
    $servicecharge = $chargee ? ($chargee->charge / 100) : 0;  // Konversi ke persentase atau 0

    // Tambahkan simbol % untuk tampilan
    // $pajak_persen = $pajak . '%';
    // $servicecharge_persen = $servicecharge . '%';
    // dd($pajak_persen, $servicecharge_persen);
    return view('transaksi.form_transaksi')->with(['dataProduk' => $data, 'dataKategori' => $dataKategori, 'dataDT' => $dataDT, 'pajak' => $pajak, 'servicecharge' => $servicecharge]);

}

public function list_produkK(){
    $dataKategori   = Kategori::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    $data           = Produk::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
    $dataDT         = Detail_transaksi::where('kode_pengguna', Auth::user()->user_code)->where('status', '0')->orderByDesc('id')->get();
    return view('transaksi.form_kalkulator')->with(['dataProduk' => $data, 'dataKategori' => $dataKategori, 'dataDT' => $dataDT]);
}

public function simpan_detailTransaksi(Request $request){
    $detailTransaksi    = new Detail_transaksi();

    // cek data tabel detail_transaksi dengan kondisi status = 0 atau belum dibayar
    $cek_data           = Detail_transaksi::where('kode_pengguna', Auth::user()->user_code)->where('status', '0');

    // kondisi apabila data ditemukan dengan kondisi status = 0 atau belum dibayar
    if($cek_data->count() > 0){
        $data        = $cek_data->first();
        $id_terakhir = $data->kode_transaksi;

        $detailTransaksi->kode_transaksi    = $data->kode_transaksi;
    }

    // kondisi apabila tidak ditemukan data dengan kondisi status = 0 atau belum dibayar
    if($cek_data->count() < 1){
        $data = Transaksi::where('kode_pengguna', Auth::user()->user_code)->max('id');
        $detailTransaksi->kode_transaksi    = 'NT' .Auth::user()->user_code .'-' .($data+1);
    }

    $detailTransaksi->kode_pengguna     = Auth::user()->user_code;
    $detailTransaksi->kode_produk       = $request->kode_produk;
    $detailTransaksi->nama_produk       = $request->nama_produk;
    $detailTransaksi->gambar_produk     = $request->gambar_produk;
    $detailTransaksi->harga_produk      = $request->harga_produk;
    $detailTransaksi->jml_produk        = $request->jml_produk;

    $detailTransaksi->harga_sub         = intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk);
    $detailTransaksi->status            = '0';

    // simpan data ke tabel detail_transaksi
    $detailTransaksi->save();

    //mengembalikan ke halaman sebelumnya tanpa reload ?? bisa pakai ajax / livewire

    return redirect()->back()->withErrors($detailTransaksi->save())->withInput();

    // return redirect(route('kelola_produk'))->with('success', 'Tambah produk berhasil.');

}

public function simpan_transaksi(Request $request)
{
    // dd($request->all());
    if ($request->has('action')) {
        if (str_starts_with($request->action, 'hapus_')) {
            $id = explode('_', $request->action)[1];
            Detail_transaksi::where('id', $id)->delete();
            return redirect()->back()->with('success', 'Item berhasil dihapus.');
        }
    }

    $kode_pengguna = Auth::user()->user_code;
    $jml_data = Detail_transaksi::where('kode_pengguna', $kode_pengguna)->where('status', '0')->count();
    $id_terakhir = Transaksi::where('kode_pengguna', $kode_pengguna)->max('id') ?? 0;

    // Pajak dan service charge
    $pajakData = Setting::where('role', 'ADMIN')
        ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
        ->select('setting.pajak')->first();
    $pajak = $pajakData ? ($pajakData->pajak / 100) : 0;

    $chargeData = Setting::where('kode_pengguna', $kode_pengguna)->first();
    $servicecharge = $chargeData ? ($chargeData->charge / 100) : 0;

    $total_pembelian = $request->total_pembelian;
    $total_pajak = $total_pembelian * $pajak;
    $total_charge = $total_pembelian * $servicecharge;
    $total_bayar = $total_pembelian + $total_pajak + $total_charge;

    // Simpan transaksi
    $transaksi = new Transaksi();
    $transaksi->kode_transaksi  = 'NT' . $kode_pengguna . '-' . ($id_terakhir + 1);
    $transaksi->kode_pengguna   = $kode_pengguna;
    $transaksi->jml_item        = $jml_data;
    $transaksi->total_bayar     = $total_pembelian;
    $transaksi->pajak           = $total_pajak;
    $transaksi->service_charge  = $total_charge;


    if ($transaksi->save()) {
        Detail_transaksi::where('status', '0')
            ->where('kode_pengguna', $kode_pengguna)
            ->update(['status' => '1']);

        // Ambil item terkait
        $items = Detail_transaksi::where('kode_transaksi', $transaksi->kode_transaksi)
            ->where('status', '1')
            ->where('created_at', '>=', now()->subMinutes(1)) // Jaga-jaga ambil data baru
            ->get();
        $tunai = $request->tunai ?? 0;
        $kembali = $request->kembali ?? 0;
        $toko = Profil_usaha::where('kode_usaha', $kode_pengguna)
        ->select('nama', 'alamat', 'telp')
        ->first();

        // Generate PDF
        $pdf = PDF::loadView('transaksi.nota', compact('transaksi', 'items', 'tunai', 'kembali', 'toko'))
            ->setPaper([0, 0, 204, 600], 'portrait'); // ukuran kertas 58mm

            return $pdf->stream('nota-' . $transaksi->kode_transaksi . '.pdf');

    }

    return redirect()->back()->withErrors(['msg' => 'Gagal menyimpan transaksi'])->withInput();
}


public function simpan_itemKalk(Request $request){
    $detailTransaksi    = new Detail_transaksi();

    // dd($request->isiText);

    // cek data tabel detail_transaksi dengan kondisi status = 0 atau belum dibayar
    $cek_data           = Detail_transaksi::where('kode_pengguna', Auth::user()->user_code)->where('status', '0');

    // kondisi apabila data ditemukan dengan kondisi status = 0 atau belum dibayar
    if($cek_data->count() > 0){
        $data        = $cek_data->first();
        $id_terakhir = $data->kode_transaksi;

        $detailTransaksi->kode_transaksi    = $data->kode_transaksi;
    }

    // kondisi apabila tidak ditemukan data dengan kondisi status = 0 atau belum dibayar
    if($cek_data->count() < 1){
        $data = Transaksi::where('kode_pengguna', Auth::user()->user_code)->max('id');
        $detailTransaksi->kode_transaksi    = 'NT' .Auth::user()->user_code .'-' .($data+1);
    }

    $detailTransaksi->kode_pengguna     = Auth::user()->user_code;
    $detailTransaksi->nama_produk       = $request->nama_produk;
    $detailTransaksi->gambar_produk     = "-";
    $detailTransaksi->harga_produk      = $request->isiText;
    $detailTransaksi->jml_produk        = '-';

    $detailTransaksi->harga_sub         = $request->isiText;
    $detailTransaksi->status            = '0';

    // simpan data ke tabel detail_transaksi
    $detailTransaksi->save();

    //simpan data tanpa reload menggunakan ajax / livewire ??

    return redirect()->back()->withErrors($detailTransaksi->save())->withInput();

    // return redirect(route('kelola_produk'))->with('success', 'Tambah produk berhasil.');

}


}
