<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller as BaseController;
use App\Modal\Kas;
use App\Modal\Pemasukan;
use App\Modal\Pengeluaran;
use App\Modal\Setting;
use App\Modal\Transaksi;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PDF;
use Illuminate\Support\Facades\Validator;

class cKas extends BaseController
{
    public function kelolaKas (Request $request){

        $kas = Kas::where('kode_pengguna', auth()->user()->user_code)
          ->orderBy('created_at', 'desc') // Urutkan dari terbaru ke terlama
          ->get();

        return view('kas.index ')->with('kas', $kas);
    }

    public function cetakKas (Request $request, $id)
    {

        $cetakKas = Kas::where('kode_pengguna', auth()->user()->user_code)
          ->where('id', $id)
          ->first();

        // return view('kas.cetakKelolaKas ')->with('data', $cetakKas);
        $pdf = PDF::loadView('kas.cetakKelolaKas', ['data' => $cetakKas])->setOptions(['defaultFont' => 'sans-serif']);
        // return $pdf->stream();
        return $pdf->download('Kas.pdf');
    }

    public function cetakKasBulanan (Request $request)
    {
        $bulanMonth = Carbon::parse($request->bulan)->translatedFormat('F Y');
        $tahun = substr($request->bulan, 0,4);
        $bulan = substr($request->bulan, 5,2);

        $tgl_awal    = date('Y-m-01', strtotime($tahun .'-' .$bulan .'-' .'01'));
        $tgl_akhir   = date('Y-m-t', strtotime($tahun .'-' .$bulan .'-' .'01'));

        $cetakKelolaKas = Kas::where('kode_pengguna', auth()->user()->user_code)
            ->whereBetween(DB::raw('date(created_at)'), [$tgl_awal, $tgl_akhir])
            ->get();

        $getNamaUsaha = User::where('user_code', auth()->user()->user_code)
        ->join('profil_usaha', 'profil_usaha.kode_usaha', '=', 'users.user_code')
        ->select('profil_usaha.nama as nama_usaha')
        ->first();
        $namaUsaha = $getNamaUsaha->nama_usaha;

        $pdf = PDF::loadView('kas.cetakKelolaKasBulan', [
            'data' => $cetakKelolaKas,
            'month' => $bulanMonth,
            'namaUsaha' => $namaUsaha
        ])
        ->setPaper('a4', 'landscape') // ⬅️ ini yang bikin jadi landscape
        ->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->download('Kas Bulan '.$bulanMonth.'.pdf');
    }

    public function simpanKas(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'uang_kas' => 'required|numeric|min:0'
        ]);

        $userCode = auth()->user()->user_code;
        $today = now()->toDateString(); // Mendapatkan tanggal hari ini (YYYY-MM-DD)

        // Cek apakah sudah ada entri untuk kode pengguna di hari ini
        $existingKas = Kas::where('kode_pengguna', $userCode)
                          ->whereDate('created_at', $today)
                          ->exists();

        if ($existingKas) {
            return redirect()->back()->with('error', 'Anda sudah menginput uang kas hari ini.');
        }

        // Simpan data ke database dengan Mass Assignment
        $kas = Kas::create([
            'kode_pengguna' => $userCode,
            'uang_kas' => $request->uang_kas,
        ]);

        // Redirect ke route dengan parameter ID
        return redirect()->route('pageKas', ['id' => $kas->id])->with('success', 'Data kas berhasil disimpan.');
    }


public function pageKas($id)
{
    $kas_id = $id;
    $kas = Kas::where('kode_pengguna', auth()->user()->user_code)->latest()->first();
    $pemasukan = Pemasukan::where('kode_pengguna', auth()->user()->user_code)
        ->where('kas_id', $kas_id) // Mengambil kas_id dari URI
        // ->sum('jumlah')
        ->get();

    $pengeluaran = Pengeluaran::where('kode_pengguna', auth()->user()->user_code)
        ->where('kas_id', $kas_id) // Mengambil kas_id dari URI
        // ->sum('jumlah')
        ->get();

    $income = Transaksi::where('kode_pengguna', Auth::user()->user_code)->whereDate('created_at', Carbon::today())->sum('total_bayar');
    $getPemasukan = Pemasukan::where('kode_pengguna', auth()->user()->user_code)
        ->where('kas_id', $kas_id) // Mengambil kas_id dari URI
        ->sum('jumlah');
    $getPengeluaran = Pengeluaran::where('kode_pengguna', auth()->user()->user_code)
        ->where('kas_id', $kas_id) // Mengambil kas_id dari URI
        ->sum('jumlah');

    // dd($getPemasukan, $getPengeluaran);

    return view('kas.pageKas', compact('kas','pemasukan', 'pengeluaran', 'kas_id', 'income', 'getPemasukan', 'getPengeluaran'));
}

public function simpanKelolaKas(Request $request)
{
    // dd($request->all());
     // Validasi data yang dikirim
    $request->validate([
        'income' => 'required|numeric',
        'pemasukan' => 'required|numeric',
        'pengeluaran' => 'required|numeric',
        'total' => 'required|numeric',
        'uang_real_tunai' => 'required|numeric',
        // 'uang_real_non_tunai' => 'required|numeric',
    ]);

    // $uang_real_tunai = $request->uang_real_tunai ?? 0;
    // $uang_real_non_tunai = $request->uang_real_non_tunai ?? 0;

    // Cari data kas berdasarkan ID atau buat baru
    $kas = Kas::updateOrCreate(
        ['id' => $request->id], // Jika ID ada, update; jika tidak, buat baru
        [
            'income' => $request->income,
            'pemasukan' => $request->pemasukan,
            'pengeluaran' => $request->pengeluaran,
            'total' => $request->total,
            'uang_real_tunai' => $request->uang_real_tunai,
            // 'uang_real_non_tunai' => $uang_real_non_tunai,
            'uang_sisa' => $request->uang_sisa,
            'keterangan_uang_sisa' => $request->keterangan_uang_sisa,
        ]
    );

    return redirect()->route('kelolaKas')->with('success', 'Data berhasil disimpan atau diperbarui!');
}



// -------------------------------------------------


// Kelola Pemasukan Kas
public function simpanPemasukanKas(Request $request)
{
    // dd($request->all());
    $request->validate([
        'keterangan' => 'required|string',
        'jumlah' => 'required|numeric|min:1'
    ]);

    Pemasukan::create([
        'kode_pengguna' => auth()->user()->user_code,
        'kas_id' => $request->kas_id,
        'jumlah' => $request->jumlah,
        'keterangan' => $request->keterangan
    ]);

    return redirect()->back()->with('success', 'Pemasukan berhasil ditambahkan!');
}
public function hapusPemasukanKas($id)
{
    $pemasukan = Pemasukan::find($id);
    $pemasukan->delete();

    return redirect()->back()->with('success', 'Pemasukan berhasil dihapus!');
}

// Kelola Pengeluaran Kas
public function simpanPengeluaranKas(Request $request)
{
    // dd($request->all());
    $request->validate([
        'keterangan' => 'required|string',
        'jumlah' => 'required|numeric|min:1'
    ]);

    Pengeluaran::create([
        'kode_pengguna' => auth()->user()->user_code,
        'kas_id' => $request->kas_id,
        'jumlah' => $request->jumlah,
        'keterangan' => $request->keterangan
    ]);

    return redirect()->back()->with('success', 'Pengeluaran berhasil ditambahkan!');
}
public function hapusPengeluaranKas($id)
{
    $pengeluaran = Pengeluaran::find($id);
    $pengeluaran->delete();

    return redirect()->back()->with('success', 'Pengeluaran berhasil dihapus!');
}


}
