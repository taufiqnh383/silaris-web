<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Bahan_baku;
use App\Modal\Stok;
use App\Modal\Peralatan;
use App\Modal\Penyesuaian_persediaan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;

class cPersediaan extends Controller
{

    /* controller admin */

    public function list_peralatan()
    {
        $dataPeralatan = Peralatan::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();

        return view('kelolaPersediaan.peralatan.list_peralatan')->with(['data' => $dataPeralatan]);
    }

    public function simpan_peralatan(Request $request)
    {
        $peralatan = new Peralatan();

        $peralatan->kode_pengguna   = Auth::user()->user_code;
        $peralatan->nama_barang     = $request->nama_barang;
        $peralatan->jumlah          = $request->jumlah;
        $peralatan->harga_beli      = $request->harga_beli;
        $peralatan->tgl_beli        = $request->tgl_beli;

        $peralatan->save();
        return redirect()->back()->withErrors($peralatan->save())->withInput();
    }

    public function ubah_peralatan(Request $request, $id)
    {
        // Ambil data berdasarkan ID
        $peralatan = Peralatan::findOrFail($id);

        // Lakukan update data
        Peralatan::where('id', $id)->update([
            'kode_pengguna'    => Auth::user()->user_code,
            'nama_barang'      => $request->nama_barang ?? $peralatan->nama_barang,
            'jumlah'           => $request->jumlah ?? $peralatan->jumlah,
            'harga_beli'       => $request->harga_beli ?? $peralatan->harga_beli,
            'tgl_beli'         => $request->tgl_beli ?? $peralatan->tgl_beli,
        ]);

        return redirect()->back()->withInput();
    }

    public function data_penyesuaian_persediaan()
    {
        $dataPenyesuaian = Penyesuaian_persediaan::where('kode_pengguna', Auth::user()->user_code)->orderByDesc('id')->get();
        // $dataPenyesuaian = Penyesuaian_persediaan::orderByDesc('id')->where('persediaan_awal', '')->get();

        return view('kelolaPersediaan.penyesuaian_persediaan.data_penyesuaian_persediaan')->with(['data' => $dataPenyesuaian]);
    }

    public function simpan_penyesuaian_persediaan(Request $request)
    {


        $persediaan = new Penyesuaian_persediaan();
        $cek = Penyesuaian_persediaan::where('kode_pengguna', Auth::user()->user_code)->where('bulan', substr($request->periode, 5))->where('tahun', substr($request->periode, 0, 4))->get();
        $bulan = Carbon::create()->month(substr($request->periode, 5))->locale('id')->monthName;
        $cek = Penyesuaian_persediaan::where('kode_pengguna', Auth::user()->user_code)->where('bulan', substr($request->periode, 5))->where('tahun', substr($request->periode, 0, 4))->get();
        $bulan = Carbon::create()->month(substr($request->periode, 5))->locale('id')->monthName;
        if ($cek->count() > 0) {
            return redirect()->back()->with('success', 'data sudah ada');
        } else {
            $persediaan->kode_pengguna      = Auth::user()->user_code;
            $persediaan->bulan              = $bulan;
            $persediaan->bulan              = $bulan;
            $persediaan->tahun              = substr($request->periode, 0, 4);
            $persediaan->persediaan_awal    = $request->persediaan_awal;
            $persediaan->persediaan_akhir   = $request->persediaan_akhir;

            $persediaan->save();
            return redirect()->back()->withErrors($persediaan->save())->withInput();
        }
    }


    public function ubah_penyesuaian_persediaan(Request $request, $id)
    {
        // Ambil data berdasarkan ID
        $penyesuaian = Penyesuaian_persediaan::findOrFail($id);

        // Cek apakah $request->periode diisi
        if ($request->filled('periode')) {
            $bulan = Carbon::create()->month(substr($request->periode, 5))->locale('id')->monthName;
            $tahun = substr($request->periode, 0, 4);
        } else {
            // Gunakan created_at jika periode tidak diisi
            $bulan = Carbon::parse($penyesuaian->created_at)->locale('id')->monthName;
            $tahun = Carbon::parse($penyesuaian->created_at)->year;
        }

        // Lakukan update data
        Penyesuaian_persediaan::where('id', $id)->update([
            'kode_pengguna'    => Auth::user()->user_code,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'persediaan_awal'  => $request->persediaan_awal ?? $penyesuaian->persediaan_awal,
            'persediaan_akhir' => $request->persediaan_akhir ?? $penyesuaian->persediaan_akhir,
        ]);

        return redirect()->back()->withInput();
    }


    // Persediaan bahan baku
    public function list_bahanBaku()
    {
        $dataBahanBaku = Bahan_baku::select(DB::raw('DISTINCT(kode) AS kode'), DB::raw('SUM(jumlah) AS jumlah'), 'id', 'nama', 'satuan', 'harga')
            ->where('kode_pengguna', Auth::user()->user_code)
            ->groupBy('kode')
            ->orderByDesc('id')
            ->get();

        // foreach($dataBahanBaku as $value){
        //     $data[] = [
        //         'kode' => $value->kodee
        //     ];
        // }

        // dd($data);

        return view('kelolaPersediaan.bahan_baku.list_bahanBaku')->with(['data' => $dataBahanBaku]);
    }

    public function kelola_bahanBaku(Request $request, $id)
    {

        $dataBahanBaku = Bahan_baku::where('id', $id)->orderByDesc('id')->get();

        foreach ($dataBahanBaku as $key => $value) {
            $kode = $value->kode;

            $data[$key] = [
                'kode' => $value->kode,
                'nama' => $value->nama,
                'satuan' => $value->satuan,
                'detail' => []
            ];
        }

        $kode = $value->kode;

        // dd($kode);

        // $cek = Bahan_baku::where('kode', $kode)->where('stok', 'ya')->get();
        $cek = Stok::where('kode_transaksi', '!=', '0')
            ->where('kode_produk', $kode)
            ->get();

        foreach ($cek as $key1 => $view) {
            $data[$key]['detail'][$key1] = [
                'jumlah'    => $view->qty,
                'harga'     => $view->harga,
                'satuan'    => $view->satuan
            ];
        }

        // dd($data);

        return view('kelolaPersediaan.bahan_baku.kelola_bahanBaku')->with(['data' => $data]);
    }

    public function simpan_bahanBaku(Request $request)
    {

        $kode_terakhir = Bahan_baku::where('kode_pengguna', Auth::user()->user_code)->max('id');

        $bahanBaku = new Bahan_baku();

        $bahanBaku->tgl_transaksi   = $request->tgl_transaksi;
        $bahanBaku->kode_pengguna   = Auth::user()->user_code;
        $bahanBaku->kode            = 'KBB-' . Auth::user()->user_code . '-' . ($kode_terakhir + 1);
        $bahanBaku->nama            = $request->nama;
        $bahanBaku->jumlah          = $request->jumlah;
        $bahanBaku->harga           = $request->harga;
        $bahanBaku->satuan          = $request->satuan;
        $bahanBaku->status          = 'masuk';

        $bahanBaku->save();
        if ($bahanBaku->save()) {
            $stok = new Stok();

            $stok->tgl_transaksi    = $request->tgl_transaksi;
            $stok->kode_pengguna    = Auth::user()->user_code;
            $stok->kode_transaksi   = "belum ada";
            $stok->kode_produk      = 'KBB-' . Auth::user()->user_code . '-' . ($kode_terakhir + 1);
            $stok->qty              = $request->jumlah;
            $stok->harga            = $request->harga;

            $stok->save();
        }
        return redirect()->back()->withErrors($bahanBaku->save())->withInput();
    }

    public function ubah_bahanBaku(Request $request, $id)
    {
        // Cek apakah ID diberikan (untuk edit) atau tidak (untuk tambah baru)
        $bahanBaku = $id ? Bahan_baku::findOrFail($id) : new Bahan_baku();

        // Tentukan kode terakhir hanya jika menambah data baru
        if (!$id) {
            $kode_terakhir = Bahan_baku::where('kode_pengguna', Auth::user()->user_code)->max('id');
            $bahanBaku->kode = 'KBB-' . Auth::user()->user_code . '-' . ($kode_terakhir + 1);
            // $bahanBaku->status = 'masuk';
        }

        // Set atau update atribut
        $bahanBaku->tgl_transaksi = Carbon::now()->format('Y-m-d');
        $bahanBaku->kode_pengguna = Auth::user()->user_code;
        $bahanBaku->nama = $request->nama;
        $bahanBaku->jumlah = $request->jumlah;
        $bahanBaku->harga = $request->harga;
        $bahanBaku->satuan = $request->satuan;
        $bahanBaku->stok = $request->satuan;

        // Simpan data bahan baku
        $bahanBaku->save();

        // Perbarui atau buat stok baru berdasarkan kode produk
        $stok = Stok::where('kode_produk', $bahanBaku->kode)->first();

        if (!$stok) {
            // Buat stok baru jika tidak ditemukan
            $stok = new Stok();
            $stok->kode_transaksi = 'belum ada'; // Nilai default
        }

        $stok->tgl_transaksi = Carbon::now()->format('Y-m-d');
        $stok->kode_pengguna = Auth::user()->user_code;
        $stok->kode_produk = $bahanBaku->kode;
        $stok->qty = $request->jumlah;
        $stok->harga = $request->harga;

        // Simpan data stok
        $stok->save();
        // Update kolom stok di bahan baku dengan ID stok
        $bahanBaku->stok = $stok->id;
        $bahanBaku->save();

        return redirect()->back()->with('success', $id ? 'Data berhasil diubah' : 'Data berhasil ditambahkan')->withInput();
    }
    public function hapus_bahanBaku($id)
    {

        Bahan_baku::where('id', $id)->delete();

        return redirect()->back();
    }

    public function simpan_stok(Request $request)
    {
        $bahanBaku = new Bahan_baku();

        // bahan baku masuk
        if ($request->aktivitas == "on") {

            // simpan bahan baku
            $bahanBaku->tgl_transaksi   = $request->tgl_transaksi;
            $bahanBaku->kode_pengguna   = Auth::user()->user_code;
            $bahanBaku->kode            = $request->kode;
            $bahanBaku->nama            = $request->nama;
            $bahanBaku->jumlah          = $request->jumlah;
            $bahanBaku->harga           = $request->harga;
            $bahanBaku->satuan          = $request->satuan;
            $bahanBaku->status          = 'masuk';
            $bahanBaku->stok            = 'ya';

            $bahanBaku->save();

            // simpan stok
            $stok = new Stok();
            $stok->tgl_transaksi    = $request->tgl_transaksi;
            $stok->kode_pengguna    = Auth::user()->user_code;
            $stok->kode_transaksi   = '1 ????';
            $stok->kode_produk      = $request->kode;
            $stok->qty              = $request->jumlah;
            $stok->harga            = $request->harga;

            $stok->save();

            return redirect()->back()->withErrors($bahanBaku->save())->withInput();
        } else {  //bahan baku keluar

            $jml_keluar  = $request->jumlah;
            $kode        = $request->kode;

            //    $cek = Bahan_baku::where('kode', $kode)
            //    ->orderBy('tgl_transaksi', 'ASC')
            //    ->where('status', 'masuk')
            //    ->where('stok', 'ya')
            //    ->get();

            $cekStok = Stok::where('kode_produk', $kode)
                ->where('kode_transaksi', '<>', '0')
                //    ->orderBy('id', 'desc')
                ->get();

            //    dd($cekStok->count());

            // $j diganti $jml_tersedia

            // $jml_tersedia = jumlah bahan baku yang tersedia habis
            $jml_tersedia = 0;

            // $jml_ada = jumlah bahan baku yang diambil tanpa kurang
            $jml_ada = 0;

            // $jml_kurang = jumlah bahan baku kurang
            $jml_kurang = '0';

            //    dd($jml_keluar);

            foreach ($cekStok as $key => $val) {
                $jml_tersedia += $val->qty;
                if ($jml_keluar <= $jml_tersedia) {
                    // dd($jml_keluar);
                    $bahanBaku = new Bahan_baku();
                    // pengurangan bahan baku
                    $bahanBaku['tgl_transaksi'] = $request->tgl_transaksi;
                    $bahanBaku->kode_pengguna   = Auth::user()->user_code;
                    $bahanBaku->kode            = $kode;
                    $bahanBaku->nama            = 'Minyak manual';
                    $bahanBaku->jumlah          = $jml_keluar;
                    $bahanBaku->harga           = $val->harga;
                    $bahanBaku->satuan          = 'KG manual';
                    $bahanBaku->status          = 'keluar';

                    $sisa = ($jml_tersedia - $jml_keluar);

                    if ($sisa == '0') {
                        $bahanBaku->stok            = 'tidak';
                    } else {
                        $bahanBaku->stok            = 'ya';
                    }
                    $bahanBaku->save();
                    Stok::where('id', $val->id)
                        ->update([
                            'kode_transaksi' => 'ppp',
                            'qty' => $sisa
                        ]);
                }
                break;
            }

            if ($jml_keluar > $jml_tersedia) {
                $jml_tersedia = 0;
                foreach ($cekStok as $vals) {
                    $jml_tersedia += $vals->qty;
                    $dataTersedia[] = [
                        'id'        => $vals->id,
                        'harga'     => $vals->harga,
                        'jm'        => $vals->qty,
                        'jumlah'    => $jml_tersedia
                    ];

                    // menghitung jumlah data pertama yang tersedia
                    $jmlAda = $vals->qty;

                    //menghitung jumlah kurang setelah mengambil data yang pertama
                    $jmlKurang = $jml_keluar - $vals->qty;

                    if ($vals->qty < $jml_keluar) {
                    }

                    //update stok
                    Stok::where('id', $vals->id)
                        ->update([
                            'kode_transaksi' => '0'
                        ]);

                    // mulai ambil data yang pertama
                    Stok::where('qty', $valueTersedia['jm'])->update([
                        'kode_transaksi' => '0'
                    ]);

                    if ($jml_tersedia > $jml_keluar) {
                        break;
                    }
                }
            }

            dd($dataTersedia);

            foreach ($dataTersedia as $valueTersedia) {
                $bahanBaku = new Bahan_baku();

                // pengurangan bahan baku
                $bahanBaku['tgl_transaksi'] = $request->tgl_transaksi;
                $bahanBaku->kode_pengguna   = Auth::user()->user_code;
                $bahanBaku->kode            = $kode;
                $bahanBaku->nama            = 'Beras manual';
                $bahanBaku->jumlah          = $valueTersedia['jm'];
                $bahanBaku->harga           = $valueTersedia['harga'];
                $bahanBaku->satuan          = 'KG manual';
                $bahanBaku->status          = 'keluar';
                $bahanBaku->stok            = 'ya';

                $bahanBaku->save();

                Stok::where('qty', $valueTersedia['jm'])->update([
                    'kode_transaksi' => '0'
                ]);
            }
            $jml_kurang = $jml_keluar - $jml_ada;
            //    dd($jml_kurang);
            // jumlah pengurangan belum sesuai

            $cekStok2 = Stok::where('kode_transaksi', '<>', '0')->get();

            foreach ($cekStok2 as $valueStok) {

                $id = $valueStok->id;
                $stokSisa  = $valueStok->qty - $jml_kurang;

                $bahanBaku = new Bahan_baku();

                // pengurangan bahan baku
                $bahanBaku['tgl_transaksi']   = $request->tgl_transaksi;
                $bahanBaku->kode_pengguna   = Auth::user()->user_code;
                $bahanBaku->kode            = $kode;
                $bahanBaku->nama            = 'Beras manual';
                $bahanBaku->jumlah          = $jml_kurang;
                $bahanBaku->harga           = $valueStok->harga;
                $bahanBaku->satuan          = 'KG manual';
                $bahanBaku->status          = 'keluar';
                $bahanBaku->stok            = 'ya';

                $bahanBaku->save();

                Stok::where('id', $id)->update([
                    'qty' => $stokSisa
                ]);
            }
        }
        // return redirect()->back()->withErrors($bahanBaku->save())->withInput();
        return redirect()->back();
    }

    public function cetak_perKode(Request $request, $kodeProduk)
    {
        $kode_produk = $kodeProduk;
        $cek = Stok::whereMonth('created_at', '09')
            ->where('kode_transaksi', '<>', '0')
            ->where('kode_produk', $kode_produk)
            ->orderBy('id', 'asc')
            ->get();

        $list = [];
        foreach ($cek as $key => $value) {
            $data[$key] = [
                'tgl' => date('d-m-Y', strtotime($value->created_at)),
                'qty' => $value->qty,
                'harga' => $value->harga,
                'transaksi' => [],
                // 'stok' => []
            ];
        }

        // dd($data);

        $daftar = Bahan_baku::whereMonth('created_at', '09')
            ->where('kode', $kode_produk)
            ->get();
        foreach ($daftar as $key1 => $val) {
            $data[$key]['transaksi'][$key1] = [
                'tgl' => date('d-m-Y', strtotime($val->created_at)),
                'jumlah' => $val->jumlah,
                'harga' => $val->harga,
                'status' => $val->status,
            ];
        }

        // $cekStok = $cek->where('')
        //                 ->get();

        // menambahkan saldo persediaan

        // mencari saldo persediaan

        $pdf = PDF::loadView('kelolaPersediaan.bahan_baku.cetak_perKode', ['data' => $data, 'kode_produk' => $kode_produk])->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->stream();
        // return $pdf->download('doc.pdf');
    }
    public function hapus_persediaan($id)
    {

        Penyesuaian_persediaan::where('id', $id)->delete();

        return redirect()->back();
    }

    public function hapus_peralatan($id)
    {

        Peralatan::where('id', $id)->delete();

        return redirect()->back();
    }
}
