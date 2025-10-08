<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
// use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Transaksi;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use App\Http\Controllers\Controller as BaseController;
use App\Modal\Detail_transaksi;

class DashboardController extends BaseController
{

    public function homeAdmin(Request $request){
         // Ambil bulan dan tahun sekarang
            $bulan = Carbon::now()->format('m');
            $tahun = Carbon::now()->format('Y');

        return view('adminSilaris.home', [
            'bulan' => $bulan,
            'tahun' => $tahun
        ]);
    }

    public function getTransactionSummary()
{
    $transaksi = Transaksi::whereDate('created_at', Carbon::today())->count();
    $pendapatan = Transaksi::whereDate('created_at', Carbon::today())->sum('total_bayar');
    $pendapatanPajak = Transaksi::whereDate('created_at', Carbon::today())->sum('pajak');
    $transaksiBulan = Transaksi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
    $pendapatanBulan = Transaksi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('pajak');
    // $transaksiTahun = Transaksi::whereYear('created_at', date('Y'))->count();
    // $pendapatanTahun = Transaksi::whereYear('created_at', date('Y'))->sum('pajak');
    $totalDevice = User::where('role', 'silaris')->count();

    return response()->json([
        'transaksiHari' => $transaksi,
        'pendapatanHari' => $pendapatan,
        'pendapatanPajak' => $pendapatanPajak,
        'transaksiBulan' => $transaksiBulan,
        'pendapatanBulan' => $pendapatanBulan,
        'totalDevice' => $totalDevice,
        // 'transaksiTahun' => $transaksiTahun,
        // 'pendapatanTahun' => $pendapatanTahun
    ]);
}


    public function getLatestTransactions()
        {
            // Ambil 10 transaksi terbaru
            // $transactions = Detail_transaksi::latest()->take(10)->get();
            $transactions =  DB::table('transaksi')
            ->join('profil_usaha', 'transaksi.kode_pengguna', '=', 'profil_usaha.kode_usaha')
            ->select('transaksi.kode_pengguna as user_code','transaksi.kode_transaksi','transaksi.total_bayar','transaksi.pajak', 'profil_usaha.nama', 'transaksi.created_at')
            ->latest()->take(25)->get();

            return response()->json($transactions);
        }
        public function topPendapatan()
        {
            $topPendapatan = DB::table('transaksi')
                ->join('profil_usaha', 'transaksi.kode_pengguna', '=', 'profil_usaha.kode_usaha')
                ->select(
                    DB::raw('SUM(transaksi.pajak) AS income'),
                    'profil_usaha.nama AS Usaha',
                    'profil_usaha.kode_usaha'
                )
                ->groupBy('profil_usaha.nama', 'profil_usaha.kode_usaha')
                ->orderBy('income', 'desc')
                ->whereMonth('transaksi.created_at', date('m'))
                ->whereYear('transaksi.created_at', date('Y'))
                ->take(5)
                ->get();

            return response()->json([
                'data' => $topPendapatan
            ]);
        }

/* end controller admin */

}
