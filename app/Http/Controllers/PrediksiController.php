<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Phpml\Regression\LeastSquares;

class PrediksiController extends Controller
{
    public function indexPrediksi(Request $request)
        {


            return view('prediksiIncome.index');
        }


    public function prediksiIncome(Request $request)
        {
            // dd($request->jumlahBulan);
            $getBulanTransaksi = DB::table('transaksi')
                ->select(
                    DB::raw("YEAR(created_at) AS tahun"),
                    DB::raw("MONTH(created_at) AS bulan"),
                    DB::raw('SUM(transaksi.total_bayar) AS income')
                )
                ->where('kode_pengguna', Auth::user()->user_code)
                ->where('created_at', '>=', now()->subMonths($request->jumlahBulan))
                ->groupBy(DB::raw("YEAR(created_at), MONTH(created_at)"))
                ->orderBy(DB::raw("YEAR(created_at), MONTH(created_at)"))
                ->get();

                // dd($getBulanTransaksi);
            // Pastikan ada minimal 2 data untuk training
            if ($getBulanTransaksi->count() < 2) {
                return back()->with('error', 'Data tidak cukup untuk prediksi.')->withInput();
            }

            // Konversi data ke format numerik untuk ML
            $bulan = [];
            $data = [];
            $counter = 1;

            foreach ($getBulanTransaksi as $record) {
                $bulan[] = [$counter];
                $data[] = $record->income;
                $counter++;
            }

            // Buat model regresi linear
            $regression = new LeastSquares();
            $regression->train($bulan, $data);

            // Prediksi bulan berikutnya setelah dataset terakhir
            $prediksi = $regression->predict([$counter]);

            // Ambil bulan terakhir dari koleksi
            if ($getBulanTransaksi->isNotEmpty()) {
                $lastRecord = $getBulanTransaksi->last(); // Ambil elemen terakhir dari koleksi
                $bulanTerakhir = $lastRecord->bulan;
                $tahunTerakhir = $lastRecord->tahun;

                // Buat objek Carbon dari bulan terakhir
                $carbonDate = Carbon::create($tahunTerakhir, $bulanTerakhir, 1);

                // Ambil bulan berikutnya
                $bulanBerikutnya = $carbonDate->addMonth()->translatedFormat('F Y'); // Contoh: "Maret 2024"
            } else {
                $bulanBerikutnya = "Data transaksi tidak ditemukan";
            }

            // Kembalikan ke view dengan alert
            return back()->with('success', 'Prediksi Income Bulan ' . $bulanBerikutnya . ': Rp ' . number_format(round($prediksi, 2), 0, ',', '.'));
        }

    // public function prediksiIncome(Request $request)
    // {
    //     $getBulanTransaksi = DB::table('transaksi')
    //         ->select(
    //             DB::raw("YEAR(created_at) AS tahun"),
    //             DB::raw("MONTH(created_at) AS bulan"),
    //             DB::raw('SUM(transaksi.total_bayar) AS income')
    //         )
    //         ->where('kode_pengguna', Auth::user()->user_code)
    //         ->where('created_at', '>=', now()->subMonths($request->jumlahBulan))
    //         ->groupBy(DB::raw("YEAR(created_at), MONTH(created_at)"))
    //         ->orderBy(DB::raw("YEAR(created_at), MONTH(created_at)"))
    //         ->get();

    //     // Cek apakah data cukup untuk training
    //     if ($getBulanTransaksi->count() < 2) {
    //         return back()->with('error', 'Data tidak cukup untuk prediksi.')->withInput();
    //     }

    //     // Konversi data ke format numerik untuk ML (menggunakan bulan asli, bukan indeks)
    //     $samples = [];
    //     $targets = [];

    //     foreach ($getBulanTransaksi as $record) {
    //         $samples[] = [$record->bulan]; // Gunakan bulan asli
    //         $targets[] = $record->income;
    //     }

    //     // Buat model regresi linear
    //     $regression = new LeastSquares();
    //     $regression->train($samples, $targets);

    //     // Ambil bulan terakhir dari dataset
    //     $lastRecord = $getBulanTransaksi->last();
    //     $bulanTerakhir = $lastRecord->bulan;
    //     $tahunTerakhir = $lastRecord->tahun;

    //     // Tentukan bulan berikutnya
    //     if ($bulanTerakhir == 12) {
    //         $bulanBerikutnya = 1;
    //         $tahunBerikutnya = $tahunTerakhir + 1;
    //     } else {
    //         $bulanBerikutnya = $bulanTerakhir + 1;
    //         $tahunBerikutnya = $tahunTerakhir;
    //     }

    //     // Prediksi income untuk bulan berikutnya
    //     $prediksi = $regression->predict([[$bulanBerikutnya]]);

    //     // Pastikan hasil prediksi berupa angka
    //     if (is_array($prediksi)) {
    //         $prediksi = $prediksi[0]; // Ambil nilai pertama jika hasilnya array
    //     }
    //     $prediksi = floatval($prediksi);

    //     // Format bulan agar lebih mudah dibaca
    //     $carbonDate = Carbon::create($tahunBerikutnya, $bulanBerikutnya, 1);
    //     $bulanBerikutnyaFormatted = $carbonDate->translatedFormat('F Y'); // Contoh: "Maret 2024"

    //     // Kembalikan ke view dengan alert
    //     return back()->with('success', 'Prediksi Income Bulan ' . $bulanBerikutnyaFormatted . ': Rp ' . number_format(round($prediksi, 2), 0, ',', '.'));
    // }

}
