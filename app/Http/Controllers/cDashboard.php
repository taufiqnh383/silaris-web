<?php

namespace App\Http\Controllers;

use App\Modal\Detail_transaksi;
use App\Modal\Kategori;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Transaksi;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;

class cDashboard extends Controller
{

/* controller silaris */
    public function dashboard(){

        return view('welcome');
    }
    public function getTransactionSummary()
    {
        $transaksi = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereDate('created_at', Carbon::today())->count();
        $pendapatan = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereDate('created_at', Carbon::today())->sum('total_bayar');

        $pendapatanPajakHari = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereDate('created_at', Carbon::today())->sum('pajak');

        $pendapatanChargeHari = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereDate('created_at', Carbon::today())->sum('service_charge');

        $transaksiBulan = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $pendapatanBulan = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total_bayar');

       $jml_pendapatanPajak = Transaksi::where('kode_pengguna', Auth::user()->user_code)
           ->whereMonth('created_at', date('m'))
           ->whereYear('created_at', date('Y'))
           ->sum('pajak');

       $jml_pendapatanCharge = Transaksi::where('kode_pengguna', Auth::user()->user_code)
           ->whereMonth('created_at', date('m'))
           ->whereYear('created_at', date('Y'))
           ->sum('service_charge');

        return response()->json([
            'transaksiHari' => $transaksi,
            'pendapatanHari' => $pendapatan,
            'jml_transaksi' => $transaksiBulan,
            'jml_pendapatan' => $pendapatanBulan,
            'jml_pendapatanPajak' => $jml_pendapatanPajak,
            'jml_pendapatanCharge' => $jml_pendapatanCharge,
            'pendapatanPajakHari' => $pendapatanPajakHari,
            'pendapatanChargeHari' => $pendapatanChargeHari
            ,
        ]);
    }
    public function getLatestTransactions()
        {
            // Ambil 10 transaksi terbaru
            // $transactions = Detail_transaksi::latest()->take(10)->get();
            $transactions =  DB::table('transaksi')
            ->join('profil_usaha', 'transaksi.kode_pengguna', '=', 'profil_usaha.kode_usaha')
            ->select('transaksi.kode_transaksi','transaksi.total_bayar','transaksi.pajak', 'transaksi.service_charge', 'profil_usaha.nama', 'transaksi.created_at')
            ->where('transaksi.kode_pengguna', Auth::user()->user_code)
            ->latest()->take(10)->get();

            return response()->json($transactions);
        }

    public function showStatistic()
        {
            $getBulanTransaksi = DB::table('transaksi')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%M %Y') as bulan_transaksi"), // Month and year label
                DB::raw('SUM(transaksi.total_bayar) AS income')                // Total income for the month
            )
            ->where('kode_pengguna', Auth::user()->user_code)                  // Filter by user_code
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy(DB::raw("YEAR(created_at), MONTH(created_at)"))           // Group by year and month
            ->orderBy(DB::raw("YEAR(created_at), MONTH(created_at)"))           // Order chronologically
            ->get();

            // Initialize arrays for labels and data
            $labels = [];
            $data = [];

            // Process each record to populate labels and data arrays
            foreach ($getBulanTransaksi as $record) {
                $labels[] = $record->bulan_transaksi; // Add the month-year label
                $data[] = $record->income;            // Add the corresponding income
            }

            // Return the data as a JSON response
            return response()->json([
                'labels' => $labels,
                'data' => $data
            ]);
        }

    public function getKategori()
        {
            $kategori = Kategori::where('kode_pengguna', Auth::user()->user_code)
            ->pluck('nama_kategori'); // Ambil hanya nama_kategori

            return response()->json($kategori);
        }
    public function getMenuFavorit(Request $request)
        {
            $kategori = $request->query('kategori'); // Ambil kategori dari query string

            $query = Detail_transaksi::select(
                    'produk.nama_produk',
                    DB::raw('SUM(detail_transaksi.jml_produk) as total_pesanan')
                )
                ->where('detail_transaksi.kode_pengguna', Auth::user()->user_code)
                ->whereMonth('detail_transaksi.created_at', date('m'))
                ->whereYear('detail_transaksi.created_at', date('Y'))
                ->join('produk', 'detail_transaksi.kode_produk', '=', 'produk.kode_produk') // Join dengan tabel produk
                ->groupBy('detail_transaksi.nama_produk')
                ->orderByDesc('total_pesanan')
                ->limit(8);

            if ($kategori && $kategori !== 'all') {
                $query->where('produk.kategori_produk', $kategori); // Filter berdasarkan kategori di tabel produk
            }

            $menuFavorit = $query->get();

            return response()->json($menuFavorit);
        }

/* end controller silaris */

}
