<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\DB;
use App\Modal\Transaksi;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use App\Http\Controllers\Controller as BaseController;

class PenggunaSilarisController extends BaseController
{
    // dd($request->all(), $user_code);
    public function ubah_toko(Request $request, $user_code)
{
    // Validasi hanya data yang wajib
    $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'no_hp' => 'sometimes|required|string|max:15',
        'email' => 'sometimes|required|email|max:255|unique:users,email,' . $user_code . ',user_code',
        'namaUsaha' => 'sometimes|required|string|max:255',
        'alamat' => 'sometimes|required|string|max:500',
        'kota' => 'sometimes|required|string|max:100',
        'telp' => 'sometimes|required|string|max:15',
        'npwp' => 'nullable|string|max:25',
    ]);

    try {
        DB::beginTransaction(); // Mulai transaksi

        // Ambil data berdasarkan user_code
        $user = DB::table('users')->where('user_code', $user_code)->first();
        $usaha = DB::table('profil_usaha')->where('kode_usaha', $user_code)->first();

        if (!$user || !$usaha) {
            return back()->with('error', 'Data tidak ditemukan.');
        }

        // Siapkan data untuk update user
        $updateUserData = array_filter([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'updated_at' => now(),
        ]);

        // Update data user jika ada data yang berubah
        if (!empty($updateUserData)) {
            DB::table('users')
                ->where('user_code', $user_code)
                ->update($updateUserData);
        }

        // Siapkan data untuk update usaha
        $updateUsahaData = array_filter([
            'nama' => $request->namaUsaha,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'telp' => $request->telp,
            'npwp' => $request->npwp,
            'updated_at' => now(),
        ]);

        // Update data usaha jika ada data yang berubah
        if (!empty($updateUsahaData)) {
            DB::table('profil_usaha')
                ->where('kode_usaha', $user_code)
                ->update($updateUsahaData);
        }

        DB::commit(); // Simpan perubahan jika tidak ada error

        return redirect(route('userSilaris'))->with('success', 'Data User & Toko berhasil diperbarui!');
    } catch (\Exception $e) {
        DB::rollBack(); // Batalkan perubahan jika terjadi error

        return back()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
    }
}


    public function indexPengguna(Request $request)
    {

        // $cekData = User::select('users.name', 'users.no_hp', 'users.email', 'users.user_code', 'users.status_akun', 'profil_usaha.nama as namaUsaha', 'profil_usaha.alamat', 'profil_usaha.kota', 'profil_usaha.telp', 'profil_usaha.npwp')
        // ->join('profil_usaha', 'users.user_code', '=', 'profil_usaha.kode_usaha')
        // ->get();
        $cekData = User::select(
            'users.name',
            'users.no_hp',
            'users.email',
            'users.user_code',
            'users.status_akun',
            'profil_usaha.nama as namaUsaha',
            'profil_usaha.alamat',
            'profil_usaha.kota',
            'profil_usaha.telp',
            'profil_usaha.npwp',
            DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
            DB::raw('SUM(transaksi.total_bayar) AS income'),
            DB::raw('SUM(transaksi.pajak) AS pajak')
        )
            ->join('profil_usaha', 'users.user_code', '=', 'profil_usaha.kode_usaha')
            ->leftJoin('transaksi', function ($join) {
                $join->on('users.user_code', '=', 'transaksi.kode_pengguna')
                    ->whereMonth('transaksi.created_at', date('m'))
                    ->whereYear('transaksi.created_at', date('Y'));
            })
            ->groupBy(
                'users.name',
                'users.no_hp',
                'users.email',
                'users.user_code',
                'users.status_akun',
                'profil_usaha.nama',
                'profil_usaha.alamat',
                'profil_usaha.kota',
                'profil_usaha.telp',
                'profil_usaha.npwp'
            )
            ->get();

        return view('adminSilaris.pengguna.pageUserSilaris')->with(['data' => $cekData]);
    }

    public function getBulanTransaksi($user_code)
    {
        $getBulanTransaksi = DB::table('transaksi')
        ->select(
            'transaksi.kode_pengguna as user_code',                        // Menyertakan user_code
            DB::raw("DATE_FORMAT(created_at, '%M %Y') as bulan_transaksi"), // Nama bulan dan tahun
            DB::raw("MONTH(created_at) as bulan"),                         // Bulan dalam angka
            DB::raw("YEAR(created_at) as tahun"),                          // Tahun
            DB::raw('SUM(transaksi.jml_item) AS jmlItem'),                 // Total item
            DB::raw('SUM(transaksi.total_bayar) AS income'),               // Total pembayaran
            DB::raw('SUM(transaksi.pajak) AS pajak')                       // Total pajak
        )
        ->where('kode_pengguna', $user_code)                               // Filter berdasarkan user_code
        ->groupBy(
            'transaksi.kode_pengguna',                                     // Grup berdasarkan user_code
            DB::raw("YEAR(created_at), MONTH(created_at)")                 // Grup berdasarkan tahun dan bulan
        )
        ->orderByRaw("YEAR(created_at) DESC, MONTH(created_at) DESC") // Urutkan dari yang terbaru ke lama
        ->get();

        return view('adminSilaris.pengguna.bulan_transaksi')->with(['getBulanTransaksi' => $getBulanTransaksi]);
    }


    public function detail_transaksi($user_code, $bulan, $tahun)
    {
        // dd($user_code, $bulan, $tahun);

        // Assign the parameters to custom variables
        $tahunTransaksi = $tahun;

        $monthName = date('F', mktime(0, 0, 0, $bulan, 1));  // 'F' gives the full month name

        $dataDetail = DB::table('transaksi')
            ->select(
                'kode_transaksi',        // Add kode_transaksi
                'kode_pengguna',         // Add kode_pengguna
                'total_bayar AS total',
                DB::raw("DATE_FORMAT(created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
                DB::raw('SUM(transaksi.total_bayar) AS income'),
                DB::raw('SUM(transaksi.pajak) AS pajak')
            )
            ->where('kode_pengguna', $user_code) //Filter by User code
            ->whereMonth('created_at', $bulan) // Filter by month
            ->whereYear('created_at', $tahun) // Filter by year
            ->groupBy('kode_transaksi', 'kode_pengguna') // Group by berdasar kode transaksi dan kode pengguna
            ->get();

        // Initialize variables to accumulate totals
        $totalIncome = 0;
        $pajak = 0;

        // Loop through the dataDetail to sum the income and tax
        foreach ($dataDetail as $detail) {
            $totalIncome += $detail->income;
            $pajak += $detail->pajak;
        }
        // $totalIncome = $dataDetail[0]->incomeTransaksi;
        // $pajak = $dataDetail[0]->pajak;

        // Calculate total payment
        // $totalPembayaran = $totalBayar + $pajak;

        return view('adminSilaris.pengguna.detail_transaksi')->with([
            'dataDetail' => $dataDetail,
            'kodeUser' => $user_code,
            'totalIncome' => $totalIncome,
            'pajak' => $pajak,
            'bulanTransaksi' => $monthName,  // Add month name variable
            'tahunTransaksi' => $tahunTransaksi   // Add year variable
        ]);
    }


    public function cetak_transaksi_bulan($user_code, $bulan, $tahun)
    {
        // dd($request->all());
        // Assign the parameters to custom variables
        $tahunTransaksi = $tahun;  // Store the year parameter

        // Get the full month name from the numeric month (1, 2, 3, ... 12)
        $monthName = date('F', mktime(0, 0, 0, $bulan, 1));  // 'F' gives the full month name

        $dataDetail = DB::table('transaksi')
            ->select(
                'kode_transaksi',        // Add kode_transaksi
                'kode_pengguna',         // Add kode_pengguna
                'total_bayar AS total',
                DB::raw("DATE_FORMAT(created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
                DB::raw('SUM(transaksi.total_bayar) AS income'),
                DB::raw('SUM(transaksi.pajak) AS pajak')
            )
            ->where('kode_pengguna', $user_code)
            ->whereMonth('created_at', $bulan) // Filter by month
            ->whereYear('created_at', $tahun) // Filter by year
            ->groupBy('kode_transaksi', 'kode_pengguna') // Group by these fields for correct aggregation
            ->get(); // Retrieve all records matching the conditions

        // Initialize variables to accumulate totals
        $totalIncome = 0;
        $pajak = 0;

        // Loop through the dataDetail to sum the income and tax
        foreach ($dataDetail as $detail) {
            $totalIncome += $detail->income;
            $pajak += $detail->pajak;
        }

        $pdf = PDF::loadView('adminSilaris.pengguna.cetak_transaksi_bulan', [
            'dataDetail' => $dataDetail,
            'kodeUser' => $user_code,
            'totalIncome' => $totalIncome,
            'pajak' => $pajak,
            'bulanTransaksi' => $monthName,  // Add month name variable
            'tahunTransaksi' => $tahunTransaksi   // Add year variable
        ])->setOptions(['defaultFont' => 'sans-serif']);
        // return $pdf->download('Transaksi.pdf');
        return $pdf->download('Transaksi ' . $monthName .'-'. $tahunTransaksi . '.pdf');
    }


    public function transaksiperDetail($noTransaksi)
    {

        // Query detail transaksi
        $dataDetail = DB::table('transaksi')
            ->select(
                'transaksi.kode_transaksi',
                'transaksi.kode_pengguna',
                DB::raw("DATE_FORMAT(transaksi.created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                'transaksi.total_bayar AS incomeTransaksi',
                'transaksi.pajak',
                'detail_transaksi.kode_produk',
                'detail_transaksi.nama_produk',
                'detail_transaksi.gambar_produk',
                'detail_transaksi.harga_produk',
                'detail_transaksi.jml_produk',
                'detail_transaksi.harga_sub',
                // 'users.kode_pengguna as kode_pengguna',
            )
            ->leftJoin('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
            // ->join('users', 'transaksi.kode_pengguna', '=', 'users.user_code')
            ->where('transaksi.kode_transaksi', $noTransaksi)
            // ->groupBy('detail_transaksi.kode_produk') // Pastikan data produk tidak terduplikasi
            ->get();

            // dd($dataDetail);

        $kodeTransaksi = $noTransaksi;
        $kodePengguna = $dataDetail[0]->kode_pengguna;
        $tanggalTransaksi = $dataDetail[0]->tanggal_transaksi;

        $totalIncome = $dataDetail[0]->incomeTransaksi;
        $pajak = $dataDetail[0]->pajak;

        // dd($tanggalTransaksi);
        return view('adminSilaris.pengguna.detail_tiapTransaksi')->with([
            'dataDetail' => $dataDetail,
            'kodeTransaksi' => $kodeTransaksi,
            'kodePengguna' => $kodePengguna,
            'tanggalTransaksi' => $tanggalTransaksi,
            'totalIncome' => $totalIncome,
            'pajak' => $pajak,
        ]);
    }

    public function cetak_tiapTransaksi($noTransaksi)
    {
        // Query detail transaksi
        $dataDetail = DB::table('transaksi')
            ->select(
                'transaksi.kode_transaksi',
                'transaksi.kode_pengguna',
                DB::raw("DATE_FORMAT(transaksi.created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                'transaksi.total_bayar AS incomeTransaksi',
                'transaksi.pajak',
                'detail_transaksi.kode_produk',
                'detail_transaksi.nama_produk',
                'detail_transaksi.gambar_produk',
                'detail_transaksi.harga_produk',
                'detail_transaksi.jml_produk',
                'detail_transaksi.harga_sub',
                // 'users.kode_pengguna as kode_pengguna',
            )
            ->leftJoin('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
            // ->join('users', 'transaksi.kode_pengguna', '=', 'users.user_code')
            ->where('transaksi.kode_transaksi', $noTransaksi)
            // ->groupBy('detail_transaksi.kode_produk') // Pastikan data produk tidak terduplikasi
            ->get();

        $kodeTransaksi = $noTransaksi;
        $kodePengguna = $dataDetail[0]->kode_pengguna;
        $tanggalTransaksi = $dataDetail[0]->tanggal_transaksi;

        $totalIncome = $dataDetail[0]->incomeTransaksi;
        $pajak = $dataDetail[0]->pajak;

        $pdf = PDF::loadView('adminSilaris.pengguna.cetak_tiapTransaksi', [
            'dataDetail' => $dataDetail,
            'kodeTransaksi' => $kodeTransaksi,
            'kodePengguna' => $kodePengguna,
            'tanggalTransaksi' => $tanggalTransaksi,
            'totalIncome' => $totalIncome,
            'pajak' => $pajak,
        ])->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->download('Transaksi ' . $noTransaksi . '.pdf');
    }

    public function transaksiperDay($user_code)
    {
        $dataDetail = DB::table('transaksi')
        ->select(
            'kode_transaksi',
            'kode_pengguna',
            'total_bayar AS total',
            DB::raw("DATE_FORMAT(created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
            DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
            DB::raw('SUM(transaksi.total_bayar) AS income'),
            DB::raw('SUM(transaksi.pajak) AS pajak')
        )
        ->where('kode_pengguna', $user_code)
        ->whereDate('created_at', Carbon::today()) // hanya transaksi hari ini
        ->groupBy('kode_transaksi', 'kode_pengguna')
        ->get();

        $dataUser = User::select(
            'users.user_code',
            'profil_usaha.nama as namaUsaha',
            'profil_usaha.alamat'
        )
        ->join('profil_usaha', 'users.user_code', '=', 'profil_usaha.kode_usaha')
        ->where('users.user_code', $user_code)
        ->get();

        // dd($dataDetail);
        // Initialize variables to accumulate totals
        $totalIncome = 0;
        $pajak = 0;

        // Loop through the dataDetail to sum the income and tax
        foreach ($dataDetail as $detail) {
            $totalIncome += $detail->income;
            $pajak += $detail->pajak;
        }

        return view('adminSilaris.pengguna.getTransaksiDay')->with([
            'dataDetail' => $dataDetail,
            'kodeUser' => $user_code,
            'nama_usaha' => $dataUser[0]->namaUsaha,
            'totalIncome' => $totalIncome,
            'pajak' => $pajak,
            'tanggalTransaksi' => Carbon::today()->format('d M Y'),  // Add month name variable
        ]);
    }

    public function detailTransaksiAll($bulan, $tahun)
    {
        // dd($user_code, $bulan, $tahun);

        // Assign the parameters to custom variables
        $tahunTransaksi = $tahun;

        $monthName = date('F', mktime(0, 0, 0, $bulan, 1));  // 'F' gives the full month name

        $dataDetail = DB::table('transaksi')
            ->select(
                'kode_transaksi',        // Add kode_transaksi
                'kode_pengguna',         // Add kode_pengguna
                'total_bayar AS total',
                DB::raw("DATE_FORMAT(created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
                DB::raw('SUM(transaksi.total_bayar) AS income'),
                DB::raw('SUM(transaksi.pajak) AS pajak')
            )
            ->whereMonth('created_at', $bulan) // Filter by month
            ->whereYear('created_at', $tahun) // Filter by year
            ->groupBy('kode_transaksi', 'kode_pengguna') // Group by berdasar kode transaksi dan kode pengguna
            ->get();

        // Initialize variables to accumulate totals
        $totalIncome = 0;
        $pajak = 0;

        // Loop through the dataDetail to sum the income and tax
        foreach ($dataDetail as $detail) {
            $totalIncome += $detail->income;
            $pajak += $detail->pajak;
        }

        return view('adminSilaris.pengguna.getSemuaTransaksiBulan')->with([
            'dataDetail' => $dataDetail,
            'totalIncome' => $totalIncome,
            'pajak' => $pajak,
            'bulanTransaksi' => $monthName,  // Add month name variable
            'tahunTransaksi' => $tahunTransaksi   // Add year variable
        ]);
    }
    public function detailTransaksiAllHari()
    {
        $hari = Carbon::now()->format('Y-m-d');

        $dataDetail = DB::table('transaksi')
            ->select(
                'kode_transaksi',        // Add kode_transaksi
                'kode_pengguna',         // Add kode_pengguna
                'total_bayar AS total',
                // DB::raw("DATE_FORMAT(created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
                DB::raw('SUM(transaksi.total_bayar) AS income'),
                DB::raw('SUM(transaksi.pajak) AS pajak')
            )
            ->whereDate('created_at', $hari) // Filter by date
            ->groupBy('kode_transaksi', 'kode_pengguna') // Group by berdasar kode transaksi dan kode pengguna
            ->get();

            // dd($dataDetail);

        // Initialize variables to accumulate totals
        $totalIncome = 0;
        $pajak = 0;

        // Loop through the dataDetail to sum the income and tax
        foreach ($dataDetail as $detail) {
            $totalIncome += $detail->income;
            $pajak += $detail->pajak;
        }
        $harinama = Carbon::now()->translatedFormat('l, j F Y'); // Contoh: Rabu, 9 April 2025
        return view('adminSilaris.pengguna.getSemuaTransaksiHari')->with([
            'dataDetail' => $dataDetail,
            'totalIncome' => $totalIncome,
            'hariTransaksi' => $harinama,
            'pajak' => $pajak
        ]);
    }


    /* end controller admin */
}
