<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Detail_transaksi;
use App\Modal\Transaksi;
use App\Modal\Produk;
use App\Modal\Bahan_baku;
use App\Modal\Penyesuaian_persediaan;
use App\Modal\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;

class cLaporan extends Controller
{

/* controller admin */

// Periode
public function lihat_laporan(Request $request)
{
    // dd($request->coba);
    $tgl_awal   = $request->tgl_awal;
    $tgl_akhir  = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;

    $data = Transaksi::select(
        DB::raw('transaksi.created_at'),
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
        DB::raw('SUM(DISTINCT transaksi.total_bayar) as total_bayar'),
        DB::raw('SUM(DISTINCT transaksi.pajak) as pajak'),
        DB::raw('SUM(DISTINCT transaksi.service_charge) as service_charge')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->groupBy(DB::raw('DATE(transaksi.created_at)'))
    ->orderBy(DB::raw('DATE(transaksi.created_at)'), 'asc')
    ->get();

    return view('laporan.lihat_laporan', ['data' => $data, 'tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir]);
}

public function cetak_laporan(Request $request)
{
    $tgl_awal   = $request->tgl_awal;
    $tgl_akhir  = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;

    $data = Transaksi::select(
                DB::raw('transaksi.created_at'),
                DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
                DB::raw('SUM(DISTINCT transaksi.total_bayar) as total_bayar'),
                DB::raw('SUM(DISTINCT transaksi.pajak) as pajak'),
                DB::raw('SUM(DISTINCT transaksi.service_charge) as service_charge')
            )
            ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
            ->groupBy(DB::raw('DATE(transaksi.created_at)'))
            ->orderBy(DB::raw('DATE(transaksi.created_at)'), 'asc')
            ->get();

    $pdf = PDF::loadView('laporan.cetak_laporan', ['data' => $data, 'tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir])->setOptions(['defaultFont' => 'sans-serif']);
    // return $pdf->stream();
    return $pdf->download('Laporan Periode.pdf');
}

public function lihat_laporanPeriodeDetail(Request $request)
{
    // Ambil tanggal awal dan akhir dari form
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;

    $kode_pengguna = Auth::user()->user_code;

    // Ambil data transaksi berdasarkan rentang tanggal (mingguan)
    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy('transaksi.kode_transaksi')
    ->orderBy('transaksi.created_at', 'asc')
    ->get();

    // Jika data kosong
    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Kembalikan ke view dengan data
    return view('laporan.lihat_laporanPeriodeDetail', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir
    ]);
}

public function cetak_laporanPeriodeDetail(Request $request)
{
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;
    $nama_bulan = Carbon::parse($tgl_awal)->translatedFormat('F Y');

    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy(
        'transaksi.kode_transaksi'
    )
    ->orderBy('transaksi.created_at', 'asc')
    ->get();

    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Load view ke PDF
    $pdf = Pdf::loadView('laporan.cetak_laporanPeriodeDetail', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir,
        'nama_bulan' => $nama_bulan,
    ]);

    return $pdf->download('laporan-periode-detail.pdf');
}

// Periode End


// Harian
public function lihat_laporanHarian(Request $request)
{
    $tanggal = $request->tanggal;
    $kode_pengguna = Auth::user()->user_code;

     // Mengambil data transaksi yang sesuai dengan tanggal dan kode pengguna
     $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereDate('transaksi.created_at', $tanggal) // Pastikan format $tanggal sesuai (Y-m-d)
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy('transaksi.kode_transaksi') // Kelompokkan berdasarkan nomor transaksi
    ->orderBy('transaksi.created_at', 'asc') // Urutkan berdasarkan waktu transaksi
    ->get();

    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data transaksi pada tanggal tersebut tidak tersedia.');
    }

    return view('laporan.lihat_laporanHarian', [
        'data' => $data,
        'tanggal' => $tanggal
    ]);
}


public function cetak_laporanHarian(Request $request)
{
    $tanggal   = $request->tanggal;
    $kode_pengguna = Auth::user()->user_code;

    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereDate('transaksi.created_at', $tanggal) // Pastikan format $tanggal sesuai (Y-m-d)
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy('transaksi.kode_transaksi') // Kelompokkan berdasarkan nomor transaksi
    ->orderBy('transaksi.created_at', 'asc') // Urutkan berdasarkan waktu transaksi
    ->get();

    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data transaksi pada tanggal tersebut tidak tersedia.');
    }

    $pdf = Pdf::loadView('laporan.cetak_laporanHarian', [
        'data' => $data,
        'tanggal' => $tanggal,
    ]);

    return $pdf->download('laporan-harian-'.date('Ymd').'.pdf');
}

// Harian End

// Mingguan

public function lihat_laporanMingguan(Request $request)
    {
        // Format minggu: "2025-W18"
        $minggu = $request->minggu;

        // Pisahkan tahun dan minggu
        $tahun = substr($minggu, 0, 4);
        $week = substr($minggu, 6, 2);

        // Dapatkan tanggal awal dan akhir dari minggu tersebut
        $tgl_awal = Carbon::now()->setISODate($tahun, $week)->startOfWeek()->format('Y-m-d');
        $tgl_akhir = Carbon::now()->setISODate($tahun, $week)->endOfWeek()->format('Y-m-d');

        $kode_pengguna = Auth::user()->user_code;
        $nama_minggu = "Minggu ke-$week Tahun $tahun";


        $data = Transaksi::join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
            ->select(
                DB::raw('DATE(transaksi.created_at) as tanggal'),
                DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
                DB::raw('SUM(DISTINCT transaksi.total_bayar) as total_bayar'),
                DB::raw('SUM(DISTINCT transaksi.pajak) as pajak'),
                DB::raw('SUM(DISTINCT transaksi.service_charge) as service_charge')
            )
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
            ->groupBy(DB::raw('DATE(transaksi.created_at)'))
            ->orderBy(DB::raw('DATE(transaksi.created_at)'), 'asc')
            ->get();


        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Data tidak tersedia.');
        }

        return view('laporan.lihat_laporanMingguan', [
            'data' => $data,
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir,
            'nama_minggu' => $nama_minggu
        ]);
    }

    public function cetak_laporanMinggu(Request $request)
{
    // Ambil tanggal awal dan akhir dari form
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;

    // Ambil data transaksi berdasarkan rentang tanggal
    $kode_pengguna = Auth::user()->user_code;

    $data = Transaksi::join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
            ->select(
                DB::raw('DATE(transaksi.created_at) as tanggal'),
                DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
                DB::raw('SUM(DISTINCT transaksi.total_bayar) as total_bayar'),
                DB::raw('SUM(DISTINCT transaksi.pajak) as pajak'),
                DB::raw('SUM(DISTINCT transaksi.service_charge) as service_charge')
            )
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
            ->groupBy(DB::raw('DATE(transaksi.created_at)'))
            ->orderBy(DB::raw('DATE(transaksi.created_at)'), 'asc')
            ->get();

    // Jika data kosong
    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Persiapkan data untuk ditampilkan pada view
    $nama_minggu = "Laporan Mingguan: $tgl_awal - $tgl_akhir";

    // Cetak dengan DOMPDF
    $pdf = \PDF::loadView('laporan.cetak_laporanMingguan', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir,
        'nama_minggu' => $nama_minggu
    ]);

    // Return file PDF
    return $pdf->download('laporan_mingguan.pdf');
}

public function lihat_laporanMingguanDetail(Request $request)
{
    // Ambil tanggal awal dan akhir dari form
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;

    $kode_pengguna = Auth::user()->user_code;
    $nama_minggu = "Minggu: $tgl_awal - $tgl_akhir"; // Nama Minggu

    // Ambil data transaksi berdasarkan rentang tanggal (mingguan)
    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy('transaksi.kode_transaksi')
    ->orderBy('transaksi.created_at', 'asc')
    ->get();

    // Jika data kosong
    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Kembalikan ke view dengan data
    return view('laporan.lihat_laporanMingguanDetail', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir,
        'nama_minggu' => $nama_minggu
    ]);
}

public function cetak_laporanMingguDetail(Request $request)
{
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;
    $nama_bulan = Carbon::parse($tgl_awal)->translatedFormat('F Y');

    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy(
        'transaksi.kode_transaksi'
    )
    ->orderBy('transaksi.created_at', 'asc')
    ->get();

    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Load view ke PDF
    $pdf = Pdf::loadView('laporan.cetak_laporanMingguDetail', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir,
        'nama_bulan' => $nama_bulan,
    ]);

    return $pdf->download('laporan-mingguan-detail.pdf');
}

// Mingguan End


// Bulanan

public function lihat_laporanBulanan(Request $request){
    // dd($request->coba);

    $tahun = substr($request->bulan, 0,4);
    $bulan = substr($request->bulan, 5,2);

    $tgl_awal    = date('Y-m-01', strtotime($tahun .'-' .$bulan .'-' .'01'));
    $tgl_akhir   = date('Y-m-t', strtotime($tahun .'-' .$bulan .'-' .'01'));

    $kode_pengguna = Auth::user()->user_code;
    $nama_bulan = Carbon::parse($tgl_awal)->translatedFormat('F Y');


    $data = Transaksi::join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
            ->select(
                DB::raw('transaksi.created_at as tanggal'),
                DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
                DB::raw('SUM(DISTINCT transaksi.total_bayar) as total_bayar'),
                DB::raw('SUM(DISTINCT transaksi.pajak) as pajak'),
                DB::raw('SUM(DISTINCT transaksi.service_charge) as service_charge')
            )
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
            ->groupBy(DB::raw('DATE(transaksi.created_at)'))
            ->orderBy(DB::raw('DATE(transaksi.created_at)'), 'asc')
            ->get();


    if ($data->isEmpty()) {
        // Jika data kosong, tampilkan alert
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    return view('laporan.lihat_laporanBulanan', ['data' => $data, 'tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir, 'nama_bulan' => $nama_bulan]);

}

public function cetak_laporanBulan(Request $request)
{
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;
    $nama_bulan = Carbon::parse($tgl_awal)->translatedFormat('F Y');

    $data = Transaksi::join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
            ->select(
                DB::raw('transaksi.created_at'),
                DB::raw('SUM(detail_transaksi.jml_produk) as jml_item'),
                DB::raw('SUM(DISTINCT transaksi.total_bayar) as total_bayar'),
                DB::raw('SUM(DISTINCT transaksi.pajak) as pajak'),
                DB::raw('SUM(DISTINCT transaksi.service_charge) as service_charge')
            )
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
            ->groupBy(DB::raw('DATE(transaksi.created_at)'))
            ->orderBy(DB::raw('DATE(transaksi.created_at)'), 'asc')
            ->get();

    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Load view ke PDF
    $pdf = Pdf::loadView('laporan.cetak_laporanBulan', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir,
        'nama_bulan' => $nama_bulan,
    ]);

    return $pdf->download('laporan-bulanan-'.$nama_bulan.'.pdf');
}

public function lihat_laporanBulananDetail(Request $request)
{


    $tgl_awal    = $request->tgl_awal;
    $tgl_akhir   = $request->tgl_akhir;

    $kode_pengguna = Auth::user()->user_code;
    $nama_bulan = Carbon::parse($tgl_awal)->translatedFormat('F Y');

    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy(
        'transaksi.kode_transaksi'
    )
    ->orderBy('transaksi.created_at', 'asc')
    ->get();


    if ($data->isEmpty()) {
        // Jika data kosong, tampilkan alert
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    return view('laporan.lihat_laporanBulanPerday', ['data' => $data, 'tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir, 'nama_bulan' => $nama_bulan]);

}

public function cetak_laporanBulanan(Request $request)
{
    $tgl_awal = $request->tgl_awal;
    $tgl_akhir = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;
    $nama_bulan = Carbon::parse($tgl_awal)->translatedFormat('F Y');

    $data = Transaksi::select(
        'transaksi.*',
        DB::raw('SUM(detail_transaksi.jml_produk) as jml_item')
    )
    ->join('detail_transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
    ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
    ->where('transaksi.kode_pengguna', $kode_pengguna)
    ->groupBy(
        'transaksi.kode_transaksi'
    )
    ->orderBy('transaksi.created_at', 'asc')
    ->get();

    if ($data->isEmpty()) {
        return redirect()->back()->with('error', 'Data tidak tersedia.');
    }

    // Load view ke PDF
    $pdf = Pdf::loadView('laporan.cetak_laporanBulanan', [
        'data' => $data,
        'tgl_awal' => $tgl_awal,
        'tgl_akhir' => $tgl_akhir,
        'nama_bulan' => $nama_bulan,
    ]);

    return $pdf->download('laporan-bulanan-detail-'.$nama_bulan.'.pdf');

}
// Bulanan End



// Detail Transaksi laporan
public function detail_transaksi(Request $request, $id)
{

    // // Ambil pajak dari setting berdasarkan role admin
    // $pajakk = Setting::where('role', 'ADMIN')
    // ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
    // ->select('setting.pajak')
    // ->first();

    // // Jika data tidak ditemukan, set nilai pajak ke 0
    // $pajak = $pajakk ? ($pajakk->pajak / 100) : 0;  // Konversi ke persentase atau 0

    // // Ambil service charge berdasarkan kode pengguna saat ini
    // $chargee = Setting::where('kode_pengguna', Auth::user()->user_code)->first();

    // // Jika data tidak ditemukan, set nilai service charge ke 0
    // $servicecharge = $chargee ? ($chargee->charge / 100) : 0;  // Konversi ke persentase atau 0

    // $data = Detail_transaksi::where('kode_transaksi', $request->id)->where('kode_pengguna', Auth::user()->user_code)->get();
    $data = DB::table('transaksi')
        ->join('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
        ->where('transaksi.kode_transaksi', $request->id)
        ->get();
    // dd($data);

        $kodeTransaksi = $data[0]->kode_transaksi;
        $totalBayar = $data[0]->total_bayar;
        $pajak = $data[0]->pajak;
        $serviceCharge = $data[0]->service_charge;
        $totalPembayaran = $totalBayar + $pajak + $serviceCharge;

    // return view('laporan.detail_transaksi', ['data' => $data, 'kode_transaksi' => $request->id, 'pajak' => $pajak, 'servicecharge' => $servicecharge]);
    return view('laporan.detail_transaksi')->with(['data' => $data,'kodeTransaksi' => $kodeTransaksi,'totalBayar' => $totalBayar,'pajak' => $pajak,'totalPembayaran' => $totalPembayaran, 'service_charge' => $serviceCharge]);
}

// Detail Transaksi laporan End


public function lihat_laporanLabaRugi(Request $request){
    // dd(substr($request->periode, 0,4));

    $periode = $request->periode;

    $tahun = substr($request->periode, 0,4);
    $bulan = substr($request->periode, 5);

    $tgl_pertama    = $request->periode .'-01';
    $tgl_terakhir   = date('Y-m-t', strtotime($tgl_pertama));

    $kode_pengguna = Auth::user()->user_code;

    $data = Transaksi::whereBetween(DB::raw('date(created_at)'), [$tgl_pertama, $tgl_terakhir])->where('kode_pengguna', $kode_pengguna)->orderByDesc('id')->get();
    return view('laporan.lihat_laporanLabaRugi', ['data' => $data, 'tgl_awal' => $tgl_pertama, 'tgl_akhir' => $tgl_terakhir, 'periode' => $periode ]);
}



public function cetak_laporanLabaRugi(Request $request){
    $periode   = $request->periode;

    $tgl_awal   = $request->tgl_awal;
    $tgl_akhir  = $request->tgl_akhir;
    $kode_pengguna = Auth::user()->user_code;
    $data =[];

    $cek = Detail_transaksi::whereYear('created_at', date('Y', strtotime($tgl_awal)))
    ->whereMonth('created_at', '=', date('m', strtotime($tgl_awal)))->get();
    $harga_penjualan = 0;
    $harga_modal = 0;
    foreach($cek as $value){

        $kodeProduk = $value->kode_produk;

        $cekProduk = Produk::where('kode_produk', $kodeProduk)->get();
        foreach($cekProduk as $value1){
            $harga_modal += $value1->harga_modal;
        }
        $harga_penjualan += $value->harga_sub;
    }

    $total_pembelian = 0;
    $cekPembelian = Bahan_baku::whereYear('created_at', date('Y', strtotime($tgl_awal)))
    ->whereMonth('created_at', '=', date('m', strtotime($tgl_awal)))->get();
    foreach($cekPembelian as $valuePembelian){
        $total_pembelian += $valuePembelian->jumlah * $valuePembelian->harga;
    }

    $cekPersediaan = Penyesuaian_persediaan::where('tahun', date('Y', strtotime($tgl_awal)))->where('bulan', date('m', strtotime($tgl_awal)))->first();

    $persediaan_awal    = $cekPersediaan->persediaan_awal;
    $persediaan_akhir   = $cekPersediaan->persediaan_akhir;

    $hargaPenjualan     = $harga_penjualan;
    $hargaModal         = $harga_modal;
    $laba               = $harga_penjualan - $harga_modal;

    $barang_tersedia_dijual = $persediaan_awal + $total_pembelian;
    $hpp                    = ($persediaan_awal + $total_pembelian) - $persediaan_akhir;
    $laba_bersih            = $harga_penjualan - $hpp;

    $data = Transaksi::whereBetween(DB::raw('date(created_at)'), [$tgl_awal, $tgl_akhir])->where('kode_pengguna', $kode_pengguna)->get();

    $pdf = PDF::loadView('laporan.cetak_laporanLabaRugi', ['hargaPenjualan' => $hargaPenjualan,'pembelian' => $total_pembelian, 'persediaan_awal' => $persediaan_awal, 'persediaan_akhir' => $persediaan_akhir, 'barang_tersedia_dijual' => $barang_tersedia_dijual, 'hpp' => $hpp, 'laba_bersih' => $laba_bersih, 'periode' => $periode])->setOptions(['defaultFont' => 'sans-serif']);
    return $pdf->stream();
}
}
