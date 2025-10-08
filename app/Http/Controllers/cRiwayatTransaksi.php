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
use App\Modal\Setting;
use App\Modal\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;

class cRiwayatTransaksi extends Controller
{

    /* controller admin */
    public function list_riwayat(){
        $dataTransaksi   = Transaksi::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
        // $data = [];
        // foreach($dataTransaksi as $value){
        //     $kodeDetail = $value->kode_transaksi;
        //     $detail      = Detail_transaksi::where('kode_pengguna', Auth::user()->user_code)
        //     // ->where('kode_pengguna', $kodeDetail)
        //     ->orderByDesc('id')->get();

        //     foreach($detail as $valuee){
        //         $data[] = [
        //             "kode_transaksi" => $valuee->kode_transaksi,
        //         ];
        //     }

        // }
        // dd($data);

        return view('transaksi.list_riwayat')->with(['dataTransaksi' => $dataTransaksi ]);
    }
    public function hapus_riwayat_transaksi($kode_transaksi){

        Detail_transaksi::where('kode_transaksi', $kode_transaksi)->delete();
        Transaksi::where('kode_transaksi', $kode_transaksi)->delete();

        return redirect()->back();
    }

    public function detail_transaksi($id){
        $dataDetail = DB::table('transaksi')
        ->join('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
        ->where('transaksi.id', $id)
        ->get();
        // dd($dataDetail);
        // $pajakPersen = Setting::all();

        // dd($pajakPersen);

        $kodeTransaksi = $dataDetail[0]->kode_transaksi;
        $totalBayar = $dataDetail[0]->total_bayar;
        $pajak = $dataDetail[0]->pajak;
        $serviceCharge = $dataDetail[0]->service_charge;
        $totalPembayaran = $totalBayar + $pajak + $serviceCharge;

        $idTransaksi = $id;

        return view('transaksi.detail_transaksi')->with(['dataDetail' => $dataDetail,'kodeTransaksi' => $kodeTransaksi,'totalBayar' => $totalBayar,'pajak' => $pajak,'totalPembayaran' => $totalPembayaran,'idTransaksi' => $idTransaksi, 'service_charge' => $serviceCharge]);
    }

    public function cetak_transaksi(Request $request){
        // dd($request->all());
        $dataDetail = DB::table('transaksi')
        ->join('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
        ->where('transaksi.id', $request->id)
        ->get();
        // dd($dataDetail);
        $tanggalTransaksi = $dataDetail[0]->created_at;
        $kodeTransaksi = $dataDetail[0]->kode_transaksi;
        $totalBayar = $dataDetail[0]->total_bayar;
        $pajak = $dataDetail[0]->pajak;
        $serviceCharge = $dataDetail[0]->service_charge;
        $totalPembayaran = $totalBayar + $pajak;

        $pdf = PDF::loadView('transaksi.cetak_transaksi', ['dataDetail' => $dataDetail, 'kodeTransaksi' => $kodeTransaksi, 'totalBayar' => $totalBayar, 'pajak' => $pajak, 'serviceCharge' => $serviceCharge,'totalPembayaran' => $totalPembayaran, 'tanggalTransaksi' => $tanggalTransaksi])->setOptions(['defaultFont' => 'sans-serif']);
        // return $pdf->stream();
        return $pdf->download('Transaksi.pdf');
    }

}
