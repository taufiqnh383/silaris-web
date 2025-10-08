<?php

namespace App\Http\Controllers\API;

use App\User;
use Illuminate\Auth\Authenticatable;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Http\Controllers\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use App\Modal\Produk;
use App\Modal\Transaksi;
use App\Modal\Detail_transaksi;
use App\Modal\Bahan_baku;
use App\Modal\Kas;
use App\Modal\Penyesuaian_persediaan;
use App\Modal\Kategori;
use App\Modal\Pemasukan;
use App\Modal\Pengeluaran;
use App\Modal\Profil_usaha;
use App\Modal\Peralatan;
use App\Modal\Riwayat_kalkulator;
use App\Modal\Satuan;
use App\Modal\Setting;
use App\Modal\Setting_printer;
use Barryvdh\DomPDF\PDF;
use Carbon\Carbon;
use Dompdf\Adapter\PDFLib;
use Illuminate\Support\Facades\Validator;


class Controller extends BaseController
{
    use Authenticatable;
    protected string $redirectTo = '/';

    protected function guard($username = null)
    {
        return Auth::guard($username);
    }

    public function login(Request $request)
    {

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,

        ];

        $remember = false;
        if (isset($request->remember)) {
            $remember = true;
        }

        if (Auth::attempt($credentials, $remember)) {
            Auth::login(Auth::user(), $remember);
            if (Auth::user()->role == 'SILARIS' && Auth::user()->status_akun != 'nonaktif') {

                // Update latitude and longitude
                $user = Auth::user();
                if ($request->has('latitude') && $request->has('longitude')) {
                    $user->latitude = $request->latitude;
                    $user->longitude = $request->longitude;
                    $user->save();
                }
                // $user->latitude = $request->latitude;
                // $user->longitude = $request->longitude;
                // $user->save();

                return response()->json([
                    'status'        => 'true',
                    'status_akun'   => $user->status_akun,
                    'kode_pengguna' =>  $user->user_code,
                    'latitude'      =>  $user->latitude,
                    'longitude'     =>  $user->longitude,
                ]);
            }
        } else {
            return response()->json([
                'status' => 'false'
            ]);
        }
    }

    public function simpanRegister(Request $request)
    {
        $request->validate([
                    'name' => 'required|string',
                    'nik' => 'required|string',
                    'alamat_pemilik' => 'required|string',
                    'noHp' => 'required|string',
                    'email' => 'required|email',
                    'username' => 'required|string|unique:users,username',
                    'password' => 'required|string',
                    'namaUsaha' => 'required|string',
                    'alamat' => 'required|string',
                    'kota' => 'required|string',
                    'telp' => 'required|string',
                    'npwp' => 'nullable|string',
                ]);
        $namaPemilik    = $request->namaPemilik;
        $nikPemilik     = $request->input('nik');        // ✅ ditambahkan
        $alamat_pemilik  = $request->input('alamat_pemilik');     // ✅ ditambahkan
        $noHp           = $request->noHp;
        $email          = $request->email;
        $latitude       = $request->latitude;
        $longitude      = $request->longitude;

        $username       = $request->username;
        $password       = $request->password;
        $namaUsaha      = $request->namaUsaha;
        $alamat         = $request->alamat;
        $kota           = $request->kota;
        $telp           = $request->telp;
        $npwp           = $request->npwp;
        $role           = 'SILARIS';

        // Cek apakah username sudah ada di database
        $usernameExists = User::where('username', $username)->exists();

        if ($usernameExists) {
            return response()->json(['error' => 'Username sudah digunakan.'], 400);
        }

        $userTerakhir = User::max('id');
        $kode = 'KS' . date('my-') . ($userTerakhir + 1);

        $user = new User();

        $user->name            = $namaPemilik;
        $user->nik             = $nikPemilik;         // ✅ disimpan
        $user->alamat_pemilik  = $alamat_pemilik;      // ✅ disimpan
        $user->no_hp           = $noHp;
        $user->email           = $email;
        $user->user_code       = $kode;
        $user->role            = $role;
        $user->username        = $username;
        $user->password        = bcrypt($password);
        $user->tgl_registrasi  = date('d-m-Y H:i:s');
        $user->status_akun     = 'nonaktif';
        $user->latitude        = $latitude;
        $user->longitude       = $longitude;
        $user->save();

        if (!$user->save()) {
            App::abort(500, 'Error');
        } else {
            $profilUsaha = new Profil_usaha();

            $profilUsaha->kode_usaha = $kode;
            $profilUsaha->nama       = $namaUsaha;
            $profilUsaha->alamat     = $alamat;
            $profilUsaha->kota       = $kota;
            $profilUsaha->telp       = $telp;
            $profilUsaha->npwp       = $npwp;
            $profilUsaha->save();

            return response()->json([
                'kode_pengguna' => $kode
            ]);
        }
    }


    public function detail_akun(Request $request)
    {

        $kode_pengguna = $request->kode_pengguna;
        $cek = DB::connection('mysql')->table('users')->select(
            'users.user_code',
            'users.name as namaPemilik',
            'users.email',
            'users.no_hp',
            'users.status_akun',
            'users.latitude',
            'users.longitude',
            'users.username',
            'profil_usaha.nama as namaUsaha',
            'profil_usaha.alamat',
            'profil_usaha.kota',
            'profil_usaha.telp',
            'profil_usaha.npwp'
        )
            ->join('profil_usaha', 'users.user_code', '=', 'profil_usaha.kode_usaha')
            ->where("users.user_code", $kode_pengguna)
            ->get();

        // foreach($cek as $value){
        //     $data[] = [
        //         'user_code' => $value->user_code,
        //         'namaPemilik' => $value->namaPemilik,
        //         'namaUsaha' => $value->namaUsaha
        //     ];
        // }

        return response()->json([
            'status' => 'true',
            'data' => $cek
        ]);
    }

    public function list_produk(Request $request)
    {
        $query = Produk::where('kode_pengguna', $request->kode_pengguna);

        if ($query->exists()) {
            $data = $query->orderByDesc('id')->get();
            $status = 'true';
        } else {
            $data = [];
            $status = 'false';
        }

        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function list_peralatan(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $data       = Peralatan::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function list_makanan(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $data = Produk::where('kode_pengguna', $user_code)->where('kategori_produk', 'Makanan')->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        return response()->json([
            'status'    => $status,
            'data'      => $data
        ]);
    }

    public function list_minuman(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $data = Produk::where('kode_pengguna', $user_code)->where('kategori_produk', 'Minuman')->orderByDesc('id')->get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function riwayat_transaksi(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $data = Transaksi::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        return response()->json([
            'data' => $data
        ]);
    }

    public function detail_transaksi(Request $request)
    {
        $kode_transaksi     = $request->kode_transaksi;
        $user_code          = $request->kode_pengguna;

        $key = 'data';

        $cek = Detail_transaksi::where('kode_transaksi', $kode_transaksi)
            ->where('kode_pengguna', $user_code)
            ->orderByDesc('id')
            ->get();

        // $data =[];
        // $detail =[];
        $data[$key] = [
            'kode_transaksi'    => $kode_transaksi,
            'kode_pengguna'     => $user_code,
        ];

        foreach ($cek as $key1 => $value) {
            $data[$key]['detail'][$key1] = [
                'id'            => $value->id,
                'kode_produk'   => $value->kode_produk,
                'nama_produk'   => $value->nama_produk,
                'harga_produk'  => $value->harga_produk,
                'jml_produk'    => $value->jml_produk,
                'harga_sub'     => $value->harga_sub
            ];
        }
        return response()->json([
            $data,
        ]);
    }

    /* manj penyesuaian persediaan */

    public function penyesuaianPersediaan(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $data       = Penyesuaian_persediaan::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function simpanPenyesuaian(Request $request)
    {

        $data = new Penyesuaian_persediaan();

        $data->kode_pengguna      = $request->kode_pengguna;
        $data->bulan              = $request->bulan;
        $data->tahun              = $request->tahun;
        $data->nama_item          = $request->nama_item;
        $data->persediaan_awal    = $request->persediaan_awal;
        $data->persediaan_akhir   = $request->persediaan_akhir;

        $data->save();
    }

    public function ubahPenyesuaian(Request $request)
    {
        $id = $request->id;
        Penyesuaian_persediaan::whereId($id)->update([
            'bulan'             => $request->bulan,
            'tahun'             => $request->tahun,
            'nama_item'         => $request->nama_item,
            'persediaan_awal'   => $request->persediaan_awal,
            'persediaan_akhir'  => $request->persediaan_akhir
        ]);
        // return redirect()->back()->withInput();
    }

    public function hapusPenyesuaian(Request $request, $id)
    {
        Penyesuaian_persediaan::whereId($id)->delete();
    }
    /* end manj penyesuaian persediaan */


    // public function simpanDetailTransaksi(Request $request){

    //     $kode_pengguna  = $request->kode_pengguna;

    //     $detailTransaksi    = new Detail_transaksi();

    //     // cek data tabel detail_transaksi dengan kondisi status = 0 atau belum dibayar
    //     $cek_data           = Detail_transaksi::where('kode_pengguna', $kode_pengguna)->where('status', '0');

    //     // kondisi apabila data ditemukan dengan kondisi status = 0 atau belum dibayar
    //     if($cek_data->count() > 0){
    //         $data        = $cek_data->first();
    //         $id_terakhir = $data->kode_transaksi;

    //         $detailTransaksi->kode_transaksi    = $data->kode_transaksi;
    //     }

    //     // kondisi apabila tidak ditemukan data dengan kondisi status = 0 atau belum dibayar
    //     if($cek_data->count() < 1){
    //         $data = Transaksi::where('kode_pengguna', $kode_pengguna)->max('id');
    //         $detailTransaksi->kode_transaksi    = 'NT' .$kode_pengguna .'-' .($data+1);
    //     }

    //     $detailTransaksi->kode_pengguna     = $kode_pengguna;
    //     $detailTransaksi->kode_produk       = $request->kode_produk;
    //     $detailTransaksi->nama_produk       = $request->nama_produk;
    //     $detailTransaksi->gambar_produk     = $request->gambar_produk;
    //     $detailTransaksi->harga_produk      = $request->harga_produk;
    //     $detailTransaksi->jml_produk        = $request->jml_produk;

    //     // $detailTransaksi->harga_sub = number_format(
    //     //     intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk),
    //     //     0, // Jumlah desimal (0 jika tidak ingin desimal)
    //     //     ',', // Pemisah desimal
    //     //     '.' // Pemisah ribuan
    //     // );

    //     $detailTransaksi->harga_sub         = intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk);
    //     $detailTransaksi->status            = '0';

    //     // simpan data ke tabel detail_transaksi
    //     $detailTransaksi->save();

    //     //mengembalikan ke halaman sebelumnya tanpa reload ?? bisa pakai ajax / livewire

    //     // return redirect()->back()->withErrors($detailTransaksi->save())->withInput();

    //     // return redirect(route('kelola_produk'))->with('success', 'Tambah produk berhasil.');

    // }

    public function simpanDetailTransaksi(Request $request)
    {

        $kode_pengguna  = $request->kode_pengguna;
        $kode_produk    = $request->kode_produk;

        $detailTransaksi    = new Detail_transaksi();

        // cek data tabel detail_transaksi dengan kondisi status = 0 atau belum dibayar
        $cek_data           = Detail_transaksi::where('kode_pengguna', $kode_pengguna)->where('kode_produk', $kode_produk)->where('status', '0')->first();

        if ($cek_data) {
            // Jika transaksi ditemukan, gunakan kode_transaksi yang ada
            $kode_transaksi = $cek_data->kode_transaksi;

            // Tambah jumlah produk dan update subtotal
            $cek_data->jml_produk += intval($request->jml_produk);
            $cek_data->harga_sub = intval(str_replace('.', '', $request->harga_produk)) * $cek_data->jml_produk;
            $cek_data->save();

            return response()->json(['message' => 'Jumlah produk berhasil diperbarui.'], 200);
        }

        // Jika transaksi belum ada, buat transaksi baru
        $lastTransactionId = Transaksi::where('kode_pengguna', $kode_pengguna)->max('id');
        $kode_transaksi = 'NT' . $kode_pengguna . '-' . ($lastTransactionId + 1);

        // // kondisi apabila data ditemukan dengan kondisi status = 0 atau belum dibayar
        // if($cek_data->count() > 0){
        //     $data        = $cek_data->first();
        //     $id_terakhir = $data->kode_transaksi;

        //     $detailTransaksi->kode_transaksi    = $data->kode_transaksi;
        // }

        // // kondisi apabila tidak ditemukan data dengan kondisi status = 0 atau belum dibayar
        // if($cek_data->count() < 1){
        //     $data = Transaksi::where('kode_pengguna', $kode_pengguna)->max('id');
        //     $detailTransaksi->kode_transaksi    = 'NT' .$kode_pengguna .'-' .($data+1);
        // }

        $detailTransaksi->kode_pengguna     = $kode_pengguna;
        $detailTransaksi->kode_transaksi = $kode_transaksi;
        $detailTransaksi->kode_produk       = $request->kode_produk;
        $detailTransaksi->nama_produk       = $request->nama_produk;
        $detailTransaksi->gambar_produk     = $request->gambar_produk;
        $detailTransaksi->harga_produk      = $request->harga_produk;
        $detailTransaksi->jml_produk        = intval($request->jml_produk);

        // $detailTransaksi->harga_sub = number_format(
        //     intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk),
        //     0, // Jumlah desimal (0 jika tidak ingin desimal)
        //     ',', // Pemisah desimal
        //     '.' // Pemisah ribuan
        // );

        $detailTransaksi->harga_sub         = intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk);
        $detailTransaksi->status            = '0';

        // simpan data ke tabel detail_transaksi
        $detailTransaksi->save();

        //mengembalikan ke halaman sebelumnya tanpa reload ?? bisa pakai ajax / livewire

        // return redirect()->back()->withErrors($detailTransaksi->save())->withInput();

        // return redirect(route('kelola_produk'))->with('success', 'Tambah produk berhasil.');
        // response JSON
        return response()->json([
            'message' => 'Detail transaksi berhasil disimpan.',
            'data' => $detailTransaksi
        ], 201);
    }

    public function simpanTransaksi(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $transaksi = new Transaksi();

        $jml_data = Detail_transaksi::where('kode_pengguna', $user_code)->where('status', '0')->count();

        $id_terakhir = Transaksi::where('kode_pengguna', $user_code)->max('id');

        // Ambil data pajak dari ADMIN
        $pajakk = Setting::where('role', 'ADMIN')
            ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
            ->select('setting.pajak')
            ->first();

        $data['pajak'] = $pajakk->pajak ?? null; // Masukkan ke array agar sesuai dengan pola Anda

        $pajak = isset($data['pajak']) && is_numeric($data['pajak']) ? ((float)$data['pajak'] / 100) : 0;

        // Ambil data service charge berdasarkan kode pengguna
        $chargee = Setting::where('kode_pengguna', $user_code)
            ->select('charge')
            ->first();

        $data['service_charge'] = $chargee->charge ?? null;

        $servicecharge = isset($data['service_charge']) && is_numeric($data['service_charge']) ? ((float)$data['service_charge'] / 100) : 0;
        // Ambil data persen
        $persen_pajak = ($pajakk && !is_null($pajakk->pajak)) ? $pajakk->pajak : 0;
        $persen_charge = ($chargee && !is_null($chargee->charge)) ? $chargee->charge : 0;

        $toko = Profil_usaha::where('kode_usaha', $user_code)
            ->select('nama as nama_usaha', 'alamat as alamat_usaha', 'telp as telp_usaha')
            ->first();

        $transaksi->kode_transaksi  = 'NT' . $user_code . '-' . ($id_terakhir + 1);
        $transaksi->kode_pengguna   = $user_code;
        $transaksi->jml_item        = $jml_data;
        $transaksi->total_bayar     = $request->total_pembelian;
        $transaksi->pajak           = $request->total_pembelian * $pajak;
        $transaksi->service_charge  = $request->total_pembelian * $servicecharge;
        // update tambah nama_pelanggan
        $transaksi->nama_pelanggan  = $request->nama_pelanggan ?? null;

        if ($transaksi->save())
            Detail_transaksi::where('status', '0')->where('kode_pengguna', $user_code)->update([
                'status' => '1',
            ]);

        return response()->json([
            'kode_transaksi' => $transaksi->kode_transaksi,
            'tgl_transaksi'  => date('d-m-Y', strtotime($transaksi->created_at)),
            'total_bayar'    => $transaksi->total_bayar,
            'pajak'          => $transaksi->pajak,
            'total_final'    => $transaksi->total_bayar + $transaksi->pajak + $transaksi->service_charge,
            'service_charge'    => $transaksi->service_charge,
            'persen_pajak'  => $pajakk->pajak,
            'persen_charge' => $chargee->charge,
            'kode_pengguna'    => $user_code,
            'nama_pelanggan'    => $transaksi->nama_pelanggan,
        ]);
    }

    public function cekBayar(Request $request)
    {
        $kode_pengguna = $request->kode_pengguna;

        // $pajakk = Setting::where('role', 'ADMIN')
        // ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
        // ->select('setting.pajak')
        // ->first();
        // // Jika data tidak ditemukan, set nilai pajak ke 0
        // // $pajak = $pajakk ? ($pajakk->pajak / 100) : 0;  // Konversi ke persentase atau 0 //Versi Lama
        // $pajak = ($pajakk && !is_null($pajakk->pajak)) ? ($pajakk->pajak / 100) : 0;

        // // Ambil service charge berdasarkan kode pengguna saat ini
        // // $chargee = Setting::where('kode_pengguna', $kode_pengguna)->first();
        // $chargee = Setting::where('kode_pengguna', $kode_pengguna)->select('charge')->first();

        // // Jika data tidak ditemukan, set nilai service charge ke 0
        // // $servicecharge = $chargee ? ($chargee->charge / 100) : 0;  // Konversi ke persentase atau 0 //Versi Lama
        // $servicecharge = ($chargee && !is_null($chargee->charge)) ? ($chargee->charge / 100) : 0;

        // Ambil data pajak dari ADMIN
        $pajakk = Setting::where('role', 'ADMIN')
            ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
            ->select('setting.pajak')
            ->first();

        $data['pajak'] = $pajakk->pajak ?? null; // Masukkan ke array agar sesuai dengan pola Anda

        $pajak = isset($data['pajak']) && is_numeric($data['pajak']) ? ((float)$data['pajak'] / 100) : 0;

        // Ambil data service charge berdasarkan kode pengguna
        $chargee = Setting::where('kode_pengguna', $kode_pengguna)
            ->select('charge')
            ->first();

        $data['service_charge'] = $chargee->charge ?? null;

        $servicecharge = isset($data['service_charge']) && is_numeric($data['service_charge']) ? ((float)$data['service_charge'] / 100) : 0;

        $cek = Detail_transaksi::where('kode_pengguna', $kode_pengguna)->where('status', '0')->get();
        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        $jumlah = 0;
        foreach ($cek as $value) {
            $jumlah += $value->harga_sub;
        }
        return response()->json([
            'status'    => $status,
            'jumlah'    => $jumlah,
            'pajak'     => $jumlah * $pajak,
            'charge'     => $jumlah * $servicecharge,
            'total_bayar'   => $jumlah + ($jumlah * $pajak) + ($jumlah * $servicecharge)
        ]);
    }

    /* manj list menu */
    public function ubahJumlahProduk(Request $request)
    {
        $id = $request->id;
        Detail_transaksi::whereId($id)->update([
            'jml_produk'        => $request->jml_produk
        ]);
        // return redirect()->back()->withInput();
    }
    /* end list menu */

    /* manj list keranjang */

    public function listKeranjang(Request $request)
    {

        $user_code  = $request->kode_pengguna;
        $data   = Detail_transaksi::where('kode_pengguna', $user_code)->where('status', '0')->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }

        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function hapusListKeranjang(Request $request, $id)
    {

        Detail_transaksi::whereId($id)->delete();
        // return redirect()->back()->withInput();
        // return redirect('/list_berita')->with('success', 'Berhasil dihapus');
    }

    public function ubahListKeranjang(Request $request)
    {

        $request->validate([
            'id' => 'required|exists:detail_transaksi,id',
            'harga_produk' => 'required|string', // Atau 'numeric' jika hanya angka
            'jml_produk' => 'required|integer|min:1', // Pastikan jumlah produk adalah integer positif
        ]);

        $id = $request->id;

        $hargaSub = intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk);

        detail_transaksi::whereId($id)->update([
            'jml_produk'   => $request->jml_produk,
            'harga_sub'    => $hargaSub
        ]);
        // return redirect()->back()->withInput();
    }

    /* end manj list keranjang */

    /* manj list penjualan */

    public function listPenjualan(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $cek       = Transaksi::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        $data = [];
        foreach ($cek as $value) {
            $data[] = [
                'tgl_transaksi' => \Carbon\Carbon::parse($value->created_at)->translatedFormat('l, d-m-Y H:i:s'),
                'kode_transaksi'    => $value->kode_transaksi,
                'total_bayar'       => $value->total_bayar,
                'pajak'             => $value->pajak,
                'service_charge'    => $value->service_charge,
                'nama_pelanggan'    => $value->nama_pelanggan
            ];
        }
        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function hapusPenjualan(Request $request, $kode_transaksi)
    {
        Transaksi::where('kode_transaksi', $kode_transaksi)->delete();
    }

    public function detailListPenjualan(Request $request)
    {
        $user_code = $request->kode_pengguna;
        // Ambil data pajak (default 0 jika tidak ditemukan atau null)
        $pajakk = Setting::where('role', 'ADMIN')
            ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
            ->select('setting.pajak')
            ->first();

        // $pajak = ($pajakk && !is_null($pajakk->pajak)) ? ($pajakk->pajak / 100) : 0;
        // Ambil service charge berdasarkan kode pengguna (default 0 jika tidak ditemukan atau null)
        $chargee = Setting::where('kode_pengguna', $user_code)
            ->select('charge')
            ->first();

        // $servicecharge = ($chargee && !is_null($chargee->charge)) ? ($chargee->charge / 100) : 0;
        // Ambil data persen
        $persen_pajak = ($pajakk && !is_null($pajakk->pajak)) ? $pajakk->pajak : 0;
        $persen_charge = ($chargee && !is_null($chargee->charge)) ? $chargee->charge : 0;


        $kode_transaksi  = $request->kode_transaksi;
        $cek       = Detail_transaksi::where('kode_transaksi', $kode_transaksi)->orderByDesc('id')->get();
        // $cek       = Detail_transaksi::where('kode_transaksi', $kode_transaksi)->where('status', '1')->orderByDesc('id')->get();
        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        $data = [];

        $jumlah = 0;
        foreach ($cek as $value) {
            $jumlah += $value->harga_sub;
            $data[] = [
                'kode_produk'   => $value->kode_produk,
                'nama_produk'   => $value->nama_produk,
                'harga_produk'  => $value->harga_produk,
                'jml_produk'    => $value->jml_produk,
                'harga_sub'     => $value->harga_sub,
                // 'pajak'         => $value->harga_sub * $pajak,
                // 'charge'        => $value->harga_sub * $servicecharge,
                'persen_pajak'  => $persen_pajak,
                'persen_charge' => $persen_charge,
                'kode_pengguna'        => $user_code
            ];
        }
        return response()->json([
            'status'    => $status,
            'total'     => $jumlah,
            'data'      => $data
        ]);
    }

    /* end manj list penjualan */

    /* manj laporan */

    public function lihatLaporanHarian(Request $request)
    {

        $tanggal        = $request->tanggal;
        $kode_pengguna  = $request->kode_pengguna;

        $cek = Detail_transaksi::select('nama_produk', DB::raw('SUM(jml_produk) AS item'),  DB::raw('SUM(harga_sub) AS subtotal'))
            ->whereDate('created_at', date('Y-m-d', strtotime($tanggal)))
            ->where('kode_pengguna', $kode_pengguna)
            // ->where('status', '1')
            ->groupBy('nama_produk')
            ->get();

        $data = [];
        $total = 0;
        foreach ($cek as $value) {
            $total += $value->subtotal;
            $data[] = [
                'nama_produk'       => $value->nama_produk,
                'jml_item'          => $value->item,
                'subtotal'          => $value->subtotal
            ];
        }

        return response()->json([
            'tgl_transaksi' => date('d-m-Y', strtotime($tanggal)),
            'total'         => $total,
            'data'          => $data
        ]);
    }

    public function cetakLaporanHarian(Request $request)
    {

        $tanggal        = $request->tanggal;
        $kode_pengguna  = $request->kode_pengguna;
        $tgl_transaksi  = date('d-m-Y', strtotime($tanggal));

        $cek = Detail_transaksi::select('nama_produk', DB::raw('SUM(jml_produk) AS item'),  DB::raw('SUM(harga_sub) AS subtotal'))
            ->whereDate('created_at', date('Y-m-d', strtotime($tanggal)))
            ->where('kode_pengguna', $kode_pengguna)
            ->groupBy('nama_produk')
            ->get();

        $data = [];
        $total = 0;
        foreach ($cek as $value) {
            $total += $value->subtotal;
            $data[] = [
                'nama_produk'       => $value->nama_produk,
                'jml_item'          => $value->item,
                'subtotal'          => $value->subtotal
            ];
        }

        return response()->json([
            'tgl_transaksi' => date('d-m-Y', strtotime($tanggal)),
            'total'         => $total,
            'data'          => $data
        ]);

        $pdf = PDF::loadView('laporan.cetakLaporanHarian', ['data' => $data, 'tgl_transaksi' => $tgl_transaksi, 'total' => $total])->setOptions(['defaultFont' => 'sans-serif']);
        return $pdf->stream();
        // return $pdf->download('doc.pdf');
    }

    public function cetakLaporanPeriode(Request $request)
    {

        $tgl_awal       = date('Y-m-d', strtotime($request->tgl_awal));
        $tgl_akhir      = date('Y-m-d', strtotime($request->tgl_akhir));
        $kode_pengguna  = $request->kode_pengguna;

        // $data = Transaksi::whereBetween(DB::raw('date(created_at)'), [$tgl_awal, $tgl_akhir])->where('kode_pengguna', $kode_pengguna)->orderByDesc('id')->get();
        $cek = Detail_transaksi::query()
            ->join('transaksi', 'detail_transaksi.kode_transaksi', '=', 'transaksi.kode_transaksi')
            ->select(
                'detail_transaksi.nama_produk',
                'detail_transaksi.harga_produk',
                'transaksi.pajak',
                DB::raw('DATE(transaksi.created_at) as tanggal'),
                DB::raw('SUM(detail_transaksi.jml_produk) AS jmlItem'),
                DB::raw('SUM(detail_transaksi.harga_sub) AS penjualan')
            )
            ->whereBetween(DB::raw('DATE(transaksi.created_at)'), [$tgl_awal, $tgl_akhir])
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->groupBy('tanggal', 'detail_transaksi.nama_produk', 'detail_transaksi.harga_produk')
            ->get();

        $data = [];
        $total = 0;
        foreach ($cek as $value) {
            $total += $value->penjualan;
            $pajak = $value->pajak;
            $grandTotal = $total + $pajak;
            $data[] = [
                'tanggal'       => date('d-m-Y', strtotime($value->tanggal)),
                'jml_item'      => $value->jmlItem,
                'harga_produk'     => $value->harga_produk,
                'nama_produk'   => $value->nama_produk
                // 'subtotal'          => $value->subtotal
            ];
        }

        return response()->json([
            'total'         => $total,
            'pajak'         => $pajak,
            'grandTotal'    => $grandTotal,
            'data'          => $data
        ]);
        // $pdf = PDF::loadView('laporan.cetakLaporanPeriode', ['data' => $data, 'total' => $total, 'pajak' => $pajak, 'grandTotal' => $grandTotal])->setOptions(['defaultFont' => 'sans-serif']);
        // return $pdf->stream();
    }

    public function lihatLaporanPeriode(Request $request)
    {

        $tgl_awal       = date('Y-m-d', strtotime($request->tgl_awal));
        $tgl_akhir      = date('Y-m-d', strtotime($request->tgl_akhir));
        $kode_pengguna  = $request->kode_pengguna;

        // $data = Transaksi::whereBetween(DB::raw('date(created_at)'), [$tgl_awal, $tgl_akhir])->where('kode_pengguna', $kode_pengguna)->orderByDesc('id')->get();

        $cek = Transaksi::select(DB::raw('DATE(created_at) as tanggal'), DB::raw('SUM(jml_item) AS jmlItem'),  DB::raw('SUM(total_bayar) AS penjualan'))
            ->whereBetween(DB::raw('date(created_at)'), [$tgl_awal, $tgl_akhir])
            ->where('kode_pengguna', $kode_pengguna)
            ->groupBy('tanggal')
            ->get();

        $data = [];
        $total = 0;
        foreach ($cek as $value) {
            $total += $value->penjualan;
            $data[] = [
                'tanggal'       => date('d-m-Y', strtotime($value->tanggal)),
                'jml_item'      => $value->jmlItem,
                'penjualan'     => $value->penjualan
                // 'subtotal'          => $value->subtotal
            ];
        }

        return response()->json([
            'total'         => $total,
            'data'          => $data
        ]);
    }
    public function listTransaksiLaporanPeriode(Request $request)
    {
        $tanggalDetail       = date('d-m-Y', strtotime($request->tanggal));
        $kode_pengguna  = $request->kode_pengguna;

        $cek = DB::table('transaksi')
            ->select(
                'transaksi.kode_transaksi',
                'transaksi.kode_pengguna',
                'transaksi.total_bayar AS total',
                DB::raw("DATE_FORMAT(transaksi.created_at, '%d %M %Y %H:%i:%s') as tanggal_transaksi"),
                DB::raw('SUM(transaksi.jml_item) AS jmlItem'),
                DB::raw('COALESCE(SUM(detail_transaksi.jml_produk), 0) AS jml_itemTransaksi'),
                DB::raw('MAX(transaksi.total_bayar) AS income'), // Gunakan MAX agar tidak terjadi duplikasi nilai
                DB::raw('MAX(transaksi.pajak) AS pajak') // Pajak juga sebaiknya MAX
            )
            ->leftJoin('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
            ->where('transaksi.kode_pengguna', $kode_pengguna)
            ->whereDate('transaksi.created_at', date('Y-m-d', strtotime($tanggalDetail)))
            ->groupBy('transaksi.kode_transaksi', 'transaksi.kode_pengguna', 'transaksi.total_bayar', 'transaksi.created_at')
            ->get();


        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }

        $data = [];
        $total = 0;
        $pajak = 0;
        $jmlitem = 0;
        foreach ($cek as $value) {
            $jmlitem += $value->jmlItem;
            $total += $value->income;
            $pajak += $value->pajak;
            $data[] = [
                'kode_transaksi'       => $value->kode_transaksi,
                'jml_itemTransaksi'     => $value->jml_itemTransaksi,
                'total_bayar'     => $value->total,
                'tanggal_transaksi'     => $value->tanggal_transaksi,
            ];
        }
        return response()->json([
            'status'        => $status,
            'total'         => $total,
            'pajak'         => $pajak,
            'jmlitem'         => $jmlitem,
            'data'          => $data
        ]);
    }

    public function lihatDetailLaporanPeriode(Request $request)
    {
        // $tanggalDetail       = date('d-m-Y', strtotime($request->tanggal));
        $kode_pengguna  = $request->kode_pengguna;
        $kode_transaksi  = $request->kode_transaksi;

        // $pajakk = Setting::where('role', 'ADMIN')
        // ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
        // ->select('setting.pajak')
        // ->first();
        // // Jika data tidak ditemukan, set nilai pajak ke 0
        // // $pajak = $pajakk ? ($pajakk->pajak / 100) : 0;  // Konversi ke persentase atau 0 //Versi Lama
        // $pajak = ($pajakk && !is_null($pajakk->pajak)) ? ($pajakk->pajak / 100) : 0;

        // $chargee = Setting::where('kode_pengguna', $kode_pengguna)->first();
        // // $servicecharge = $chargee ? ($chargee->charge / 100) : 0; //Versi Lama
        // $servicecharge = ($chargee && !is_null($chargee->charge)) ? ($chargee->charge / 100) : 0;

        // Ambil data pajak dari ADMIN
        $pajakk = Setting::where('role', 'ADMIN')
            ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
            ->select('setting.pajak')
            ->first();

        $data['pajak'] = $pajakk->pajak ?? null; // Masukkan ke array agar sesuai dengan pola Anda

        $pajak = isset($data['pajak']) && is_numeric($data['pajak']) ? ((float)$data['pajak'] / 100) : 0;

        // Ambil data service charge berdasarkan kode pengguna
        $chargee = Setting::where('kode_pengguna', $kode_pengguna)
            ->select('charge')
            ->first();

        $data['service_charge'] = $chargee->charge ?? null;

        $servicecharge = isset($data['service_charge']) && is_numeric($data['service_charge']) ? ((float)$data['service_charge'] / 100) : 0;


        $cek = DB::table('transaksi')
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
                'detail_transaksi.harga_sub'
            )
            ->leftJoin('detail_transaksi', 'transaksi.kode_transaksi', '=', 'detail_transaksi.kode_transaksi')
            // ->where('transaksi.kode_pengguna', $kode_pengguna) // Filter kode pengguna
            ->where('transaksi.kode_transaksi', $kode_transaksi) // Filter kode pengguna
            // ->whereDate('transaksi.created_at', date('Y-m-d', strtotime($tanggalDetail))) // Filter berdasarkan tanggal
            ->get();

        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }

        $data = [];
        $total = 0;
        $pajak = 0;
        foreach ($cek as $value) {
            $total += $value->incomeTransaksi;
            $pajak += $value->pajak;
            $data[] = [
                'kode_transaksi'       => $value->kode_transaksi,
                'kode_produk'       => $value->kode_produk,
                'nama_produk'      => $value->nama_produk,
                'harga_produk'     => $value->harga_produk,
                'jml_produk'     => $value->jml_produk,
                'harga_sub'     => $value->harga_sub,
                'pajak'         => $value->harga_sub * $pajak,
                'charge'        => $value->harga_sub * $servicecharge
            ];
        }
        return response()->json([
            'status'        => $status,
            'total'         => $total,
            'pajak_total'         => $pajak,
            'data'          => $data
        ]);
    }

    public function detailListLaporanPeriode(Request $request)
    {
        $kode_pengguna  = $request->kode_pengguna;
        // $pajakk = Setting::where('role', 'ADMIN')
        // ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
        // ->select('setting.pajak')
        // ->first();
        // // Jika data tidak ditemukan, set nilai pajak ke 0
        // // $pajak = $pajakk ? ($pajakk->pajak / 100) : 0;  // Konversi ke persentase atau 0 //Versi Lama
        // $pajak = ($pajakk && !is_null($pajakk->pajak)) ? ($pajakk->pajak / 100) : 0;

        // // Ambil service charge berdasarkan kode pengguna saat ini
        // $chargee = Setting::where('kode_pengguna', $kode_pengguna)->first();

        // // Jika data tidak ditemukan, set nilai service charge ke 0
        // // $servicecharge = $chargee ? ($chargee->charge / 100) : 0;  // Konversi ke persentase atau 0 //Versi Lama
        // $servicecharge = ($chargee && !is_null($chargee->charge)) ? ($chargee->charge / 100) : 0;
        // Ambil data pajak dari ADMIN
        $pajakk = Setting::where('role', 'ADMIN')
            ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
            ->select('setting.pajak')
            ->first();

        $data['pajak'] = $pajakk->pajak ?? null; // Masukkan ke array agar sesuai dengan pola Anda

        $pajak = isset($data['pajak']) && is_numeric($data['pajak']) ? ((float)$data['pajak'] / 100) : 0;

        // Ambil data service charge berdasarkan kode pengguna
        $chargee = Setting::where('kode_pengguna', $kode_pengguna)
            ->select('charge')
            ->first();

        $data['service_charge'] = $chargee->charge ?? null;

        $servicecharge = isset($data['service_charge']) && is_numeric($data['service_charge']) ? ((float)$data['service_charge'] / 100) : 0;

        $created_at  = $request->created_at;
        $cek       = Detail_transaksi::where('created_at', $created_at)->where('status', '1')->orderByDesc('id')->get();
        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        $data = [];

        $jumlah = 0;
        foreach ($cek as $value) {
            $jumlah += $value->harga_sub;
            $data[] = [
                'kode_produk'   => $value->kode_produk,
                'nama_produk'   => $value->nama_produk,
                'harga_produk'  => $value->harga_produk,
                'jml_produk'    => $value->jml_produk,
                'harga_sub'     => $value->harga_sub,
                'pajak'         => $value->harga_sub * $pajak,
                'charge'        => $value->harga_sub * $servicecharge
            ];
        }
        return response()->json([
            'status'    => $status,
            'total'     => $jumlah,
            'data'      => $data
        ]);
    }
    /* end manj laporan */

    public function simpanDetTransaksiKal(Request $request)
    {

        $kode_pengguna  = $request->kode_pengguna;

        $detailTransaksi    = new Detail_transaksi();

        // cek data tabel detail_transaksi dengan kondisi status = 0 atau belum dibayar
        $cek_data           = Detail_transaksi::where('kode_pengguna', $kode_pengguna)->where('status', '0');

        // kondisi apabila data ditemukan dengan kondisi status = 0 atau belum dibayar
        if ($cek_data->count() > 0) {
            $data        = $cek_data->first();
            $id_terakhir = $data->kode_transaksi;

            $detailTransaksi->kode_transaksi    = $data->kode_transaksi;
        }

        // kondisi apabila tidak ditemukan data dengan kondisi status = 0 atau belum dibayar
        if ($cek_data->count() < 1) {
            $data = Transaksi::where('kode_pengguna', $kode_pengguna)->max('id');
            $detailTransaksi->kode_transaksi    = 'NT' . $kode_pengguna . '-' . ($data + 1);
        }

        $detailTransaksi->kode_pengguna     = $kode_pengguna;
        $detailTransaksi->kode_produk       = 'KP-000';
        $detailTransaksi->nama_produk       = $request->nama_produk;
        $detailTransaksi->gambar_produk     = 'makanan.png';
        $detailTransaksi->harga_produk      = $request->harga_produk;
        $detailTransaksi->jml_produk        = $request->jml_produk;

        $detailTransaksi->harga_sub         = intval(str_replace('.', '', $request->harga_produk)) * intval($request->jml_produk);
        $detailTransaksi->status            = '0';

        // simpan data ke tabel detail_transaksi
        $detailTransaksi->save();

        //mengembalikan ke halaman sebelumnya tanpa reload ?? bisa pakai ajax / livewire

        // return redirect()->back()->withErrors($detailTransaksi->save())->withInput();

        // return redirect(route('kelola_produk'))->with('success', 'Tambah produk berhasil.');

    }


    /* manj produk */
    public function simpanProduk(Request $request)
    {
        $produk = new Produk();
        $produk->kategori_produk    = str_replace('"', '', $request->kategori_produk);
        $produk->nama_produk        = str_replace('"', '', $request->nama_produk);
        $produk->isian1             = str_replace('"', '', $request->isian1);
        $produk->satuan1            = str_replace('"', '', $request->satuan1);
        $produk->isian2             = str_replace('"', '', $request->isian2);
        $produk->satuan2            = str_replace('"', '', $request->satuan2);
        $produk->isian3             = str_replace('"', '', $request->isian3);
        $produk->satuan3            = str_replace('"', '', $request->satuan3);
        $produk->harga_produk       = str_replace('"', '', $request->harga_produk);
        $produk->harga_modal        = str_replace('"', '', $request->harga_modal);
        $produk->favorit            = $request->favorit;
        $produk->diskon             = $request->diskon;
        $produk->kode_pengguna      = str_replace('"', '', $request->kode_pengguna);

        $id_terakhir = Produk::max('id');

        $produk->kode_produk      = 'KP-' . str_replace('"', '', $request->kode_pengguna) . '-' . ($id_terakhir + 1);

        if ($request->file('file')) {
            $file       = $request->file('file');
            $ekstensi   = '.' . $file->getClientOriginalExtension();
            $filename   = 'GP-' . ($id_terakhir + 1) . $ekstensi;

            $produk->gambar_produk = $filename;

            // File upload location
            $location = 'storage/produk';

            // Upload file
            $file->move($location, $filename);
        }

        $produk->save();
        // return redirect()->back()->withErrors($produk->save())->withInput();

    }

    public function ubahProduk(Request $request)
    {
        $id = $request->id;
        Produk::whereId($id)->update([
            'kategori_produk'   => $request->kategori_produk,
            'nama_produk'       => $request->nama_produk,
            'harga_produk'      => $request->harga_produk,
            'harga_modal'       => $request->harga_modal
        ]);
        // return redirect()->back()->withInput();
    }

    public function hapusProduk(Request $request, $id)
    {

        Produk::whereId($id)->delete();
        // return redirect()->back()->withInput();
        // return redirect('/list_berita')->with('success', 'Berhasil dihapus');
    }
    /* end manj produk */

    /* manj peralatan */
    public function simpanPeralatan(Request $request)
    {
        $peralatan = new Peralatan();

        $peralatan->kode_pengguna = $request->kode_pengguna;
        $peralatan->nama_barang   = $request->nama_barang;
        $peralatan->jumlah        = $request->jumlah;
        $peralatan->harga_beli    = $request->harga_beli;
        $peralatan->tgl_beli      = $request->tgl_beli;

        $peralatan->save();
    }

    public function ubahPeralatan(Request $request)
    {
        $id = $request->id;
        Peralatan::whereId($id)->update([
            'nama_barang'       => $request->nama_barang,
            'jumlah'            => $request->jumlah,
            'harga_beli'        => $request->harga_beli,
            'tgl_beli'          => $request->tgl_beli
        ]);
        // return redirect()->back()->withInput();
    }

    public function hapusPeralatan(Request $request, $id)
    {
        Peralatan::whereId($id)->delete();
    }
    /* end manj peralatan */

    /* manj kategori */

    public function listKategori(Request $request)
    {
        $user_code = $request->kode_pengguna;

        // Cek apakah ada kategori yang sesuai
        $query = Kategori::where('kode_pengguna', $user_code);

        if ($query->exists()) {
            $data = $query->get();
            $status = 'true';

            // Proses data kategori dan jumlah produk
            $dataa = $data->map(function ($value) use ($user_code) {
                $nama = $value->nama_kategori;
                $id = $value->id;
                $jml_item = Produk::where('kategori_produk', $nama)
                    ->where('kode_pengguna', $user_code)
                    ->count();

                return [
                    'id' => $id,
                    'nama_kategori' => $nama,
                    'jml_item' => $jml_item
                ];
            });
        } else {
            $dataa = [];
            $status = 'false';
        }
        return response()->json([
            'status' => $status,
            'data' => $dataa
        ]);
    }

    public function simpanKategori(Request $request)
    {
        $kategori = new Kategori();

        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->kode_pengguna = $request->kode_pengguna;

        $id_terakhir = Kategori::max('id');
        $kategori->kode_kategori      = 'KK-' . str_replace('"', '', $request->kode_pengguna) . '-' . ($id_terakhir + 1);

        $kategori->save();
    }

    public function ubahKategori(Request $request)
    {

        $id = $request->id;
        $cekKategori = Kategori::where('id', $id)->get();
        $data = [];
        foreach ($cekKategori as $vKategori) {
            $kategoriAwal = $vKategori->nama_kategori;

            $cekProduk = Produk::where('kategori_produk', $kategoriAwal)->get();
            foreach ($cekProduk as $vProduk) {

                $cekId = $vProduk->id;
                // $data[] =[
                //     'id' => $cekId,
                // ];

                Produk::whereId($cekId)->update([
                    'kategori_produk'   => $request->nama_kategori,
                ]);
            }
        }

        Kategori::whereId($id)->update([
            'nama_kategori'   => $request->nama_kategori,
        ]);

        // return redirect()->back()->withInput();
    }

    public function hapusKategori(Request $request, $id)
    {
        Kategori::whereId($id)->delete();
    }
    /* end manj kategori */

    /* manj outlet */
    public function pageOutlet(Request $request)
    {

        $user_code  = $request->kode_pengguna;
        $data   = Profil_usaha::where('kode_usaha', $user_code)->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }

        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function ubahOutlet(Request $request)
    {

        // Mengambil kode pengguna (kode usaha)
        $user_code = $request->kode_pengguna;

        // Mencari outlet berdasarkan kode usaha
        $outlet = Profil_usaha::where('kode_usaha', $user_code)->first();

        // Jika outlet ditemukan, lakukan update
        if ($outlet) {
            $outlet->update([
                'nama'      => $request->nama,
                'alamat'    => $request->alamat,
                'kota'      => $request->kota,
                'telp'      => $request->telp
            ]);

            return response()->json([
                'status' => 'true',
                'message' => 'Outlet berhasil diubah',
                'data' => $outlet
            ]);
        } else {
            // Jika outlet tidak ditemukan
            return response()->json([
                'status' => 'false',
                'message' => 'Outlet tidak ditemukan'
            ]);
        }

        // $kode_usaha = $request->kode_usaha;
        // Profil_usaha::whereId('kode_usaha', $kode_usaha)->update([
        //     'nama'      => $request->nama,
        //     'alamat'    => $request->alamat,
        //     'kota'      => $request->kota,
        //     'telp'      => $request->telp
        // ]);
    }
    /* end manj outlet */

    /* manj satuan */
    public function list_satuan(Request $request)
    {
        $user_code  = $request->kode_pengguna;
        $data       = Satuan::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }
        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }
    /* end manj satuan */

    // GOBIZ
    public function catalog(Request $request)
    {
        $uri =  "https://api.partner-sandbox.gobiz.co.id/integrations/gofood/outlets/G7756030S/v2/catalog";

        $scope = "gofood:catalog:write gofood:catalog:read gofood:order:write gofood:order:read gofood:outlet:write promo:food_promo:read promo:food_promo:write";

        $responseToken = Http::withHeaders([
            'Authorization' => 'Basic RVZ3b0VCQ2VpYlpzR1l6dzpXS2dTbTFYbmRyQmJXRVM1UTJ3VTE5cmFGc0NQZkR1aw==',
            'Accept' => 'application/json'
        ])->asForm()->post('https://integration-goauth.gojekapi.com/oauth2/token', [
            'grant_type' => 'client_credentials',
            'scope' => $scope
        ]);

        $dataToken = json_decode($responseToken->body(), false);
        // return $dataToken->access_token;
        // dd($dataToken);

        $responseCatalog = Http::withHeaders([
            'Authorization' => 'Bearer ' . $dataToken->access_token,
            'Accept' => 'application/json'
        ])->get($uri, []);

        dd($responseCatalog->status(), $responseCatalog->body());

        // dd($responseCatalog->body());

        // $dataCatalog = json_encode(json_decode($responseCatalog->body()));
        $dataCatalog = json_decode($responseCatalog->body(), true);

        // return $dataCatalog->success;

        return $dataCatalog;

        // if ($responseCatalog->ok())
        //     return json_decode($responseCatalog->body(), false);
        // else
        //     return json_decode("", false);
    }

    public function waitingAcceptance(Request $request)
    {
        $uri =  "https://api.partner-sandbox.gobiz.co.id/integrations/partner/v1/notification-subscriptions";

        $scope = "gofood:catalog:write gofood:catalog:read gofood:order:write gofood:order:read gofood:outlet:write promo:food_promo:read promo:food_promo:write";

        $responseToken = Http::withHeaders([
            'Authorization' => 'Basic RVZ3b0VCQ2VpYlpzR1l6dzpXS2dTbTFYbmRyQmJXRVM1UTJ3VTE5cmFGc0NQZkR1aw==',
            'Accept' => 'application/json'
        ])->asForm()->post('https://integration-goauth.gojekapi.com/oauth2/token', [
            'grant_type' => 'client_credentials',
            'scope' => $scope
        ]);

        $dataToken = json_decode($responseToken->body(), false);

        // dd($dataToken->access_token);

        $responseNotifikasi = Http::withHeaders([
            'Authorization' => 'Bearer ' . $dataToken->access_token,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        ])->post('https://api.partner-sandbox.gobiz.co.id/integrations/partner/v1/notification-subscriptions', [
            'event' => 'gofood.order.awaiting_merchant_acceptance',
            'url' => 'https://ekasir.pijarmulyautama.com/api/sample_notifGobiz',
            'active' => true
        ])->json();

        // dd($responseNotifikasi);

        $data = [];
        foreach ($responseNotifikasi as $value) {
            $cek = $value->success;
            if ($cek == 'true') {
                $detail[] = $value->data;
                foreach ($detail as $cekd) {
                    $data[] = [
                        'subscription' => $cekd->subscription
                    ];
                }
            }
        }

        dd($data);

        return $responseNotifikasi;
    }


    // manj Persediaan bahan baku
    public function listBahanbaku(Request $request)
    {
        $user_code  = $request->kode_pengguna;

        $data       = Bahan_baku::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        if ($data->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }

        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    public function ubahBahanbaku(Request $request)
    {
        $id = $request->id;
        Bahan_baku::whereId($id)->update([
            'nama'         => $request->nama,
            'jumlah'       => $request->jumlah,
            'satuan'       => $request->satuan,
            'harga'        => $request->harga
        ]);
        // return redirect()->back()->withInput();
    }

    public function simpanBahanbaku(Request $request)
    {
        $data = new Bahan_baku();

        $data->kode_pengguna = $request->kode_pengguna;
        $data->nama          = $request->nama;
        $data->jumlah1      = $request->jumlah1;
        $data->satuan1       = $request->satuan1;
        $data->jumlah2       = $request->jumlah2;
        $data->satuan2       = $request->satuan2;
        $data->jumlah3       = $request->jumlah3;
        $data->satuan3       = $request->satuan3;
        $data->jumlah        = $request->jumlah;
        $data->satuan        = $request->satuan;
        $data->harga         = $request->harga;

        $id_terakhir = Bahan_baku::max('id');

        $data->kode      = 'KB-' . str_replace('"', '', $request->kode_pengguna) . '-' . ($id_terakhir + 1);

        $data->save();
    }

    public function hapusBahanbaku(Request $request, $id)
    {
        Bahan_baku::whereId($id)->delete();
    }
    // end manj Persediaan bahan baku

    // manj riwayat kalkulator
    public function listRiwayatKalkulator(Request $request)
    {
        $user_code  = $request->kode_pengguna;

        $cek       = Riwayat_kalkulator::where('kode_pengguna', $user_code)->orderByDesc('id')->get();
        if ($cek->count() > 0) {
            $status = 'true';
        } else {
            $status = 'false';
        }

        $data = [];
        foreach ($cek as $value) {
            $data[] = [
                'id'                => $value->id,
                'tanggal'     => date('d-m-Y', strtotime($value->created_at)),
                // 'kode_transaksi'    => $value->kode_transaksi,
                'operasi'           => $value->operasi,
                'hasil'             => $value->hasil
            ];
        }

        return response()->json([
            'status' => $status,
            'data' => $data
        ]);
    }

    // Versi Lama
    // public function simpanRiwayatKalkulator(Request $request)
    // {

    //     $user_code  = $request->kode_pengguna;

    //     // Ambil ID terakhir untuk menentukan kode transaksi berikutnya
    //     $id_terakhir = Riwayat_kalkulator::where('kode_pengguna', $user_code)->max('id') ?? 0;

    //     // Simpan data ke tabel Riwayat_kalkulator
    //     $data = new Riwayat_kalkulator();
    //     $data->kode_transaksi = 'NT' . $user_code . '-' . ($id_terakhir + 1);
    //     $data->kode_pengguna  = $user_code;
    //     $data->operasi        = $request->operasi;
    //     $data->hasil          = $request->hasil;
    //     $data->save();

    //     // Ambil data pajak (default 0 jika tidak ditemukan)
    //     $pajakk = Setting::where('role', 'ADMIN')
    //         ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
    //         ->select('setting.pajak')
    //         ->first();
    //     $pajak = $pajakk ? ($pajakk->pajak / 100) : 0;

    //     // Ambil service charge berdasarkan kode pengguna (default 0 jika tidak ditemukan)
    //     $chargee = Setting::where('kode_pengguna', $user_code)->first();
    //     $servicecharge = $chargee ? ($chargee->charge / 100) : 0;

    //     // Simpan data ke tabel Transaksi
    //     $transaksi = new Transaksi();
    //     $transaksi->kode_transaksi  = $data->kode_transaksi;
    //     $transaksi->kode_pengguna   = $user_code;
    //     $transaksi->jml_item     = 1;
    //     $transaksi->total_bayar     = $request->hasil;
    //     $transaksi->pajak           = $request->hasil * $pajak;
    //     $transaksi->service_charge  = $request->hasil * $servicecharge;
    //     $transaksi->save(); // Simpan data transaksi

    //     $riwayatTransaksi = new Detail_transaksi();
    //     $riwayatTransaksi->kode_transaksi = $data->kode_transaksi;
    //     $riwayatTransaksi->kode_pengguna = $user_code;
    //     $riwayatTransaksi->kode_produk = '';
    //     $riwayatTransaksi->nama_produk = 'kalkulator';
    //     $riwayatTransaksi->gambar_produk = '';
    //     $riwayatTransaksi->harga_produk = $request->operasi;
    //     $riwayatTransaksi->jml_produk = 1;
    //     $riwayatTransaksi->harga_sub = $request->hasil;
    //     $riwayatTransaksi->save();


    //     return response()->json([
    //         'message' => 'Data berhasil disimpan',
    //         'kode_transaksi' => $data->kode_transaksi,
    //         'total_bayar' => $transaksi->total_bayar,
    //         'pajak' => $transaksi->pajak,
    //         'service_charge' => $transaksi->service_charge,
    //     ], 201);
    // }
    // Versi Lama End
    public function simpanRiwayatKalkulator(Request $request)
    {

        $user_code  = $request->kode_pengguna;

        // Ambil ID terakhir untuk menentukan kode transaksi berikutnya
        $id_terakhir = Riwayat_kalkulator::where('kode_pengguna', $user_code)->max('id') ?? 0;

        // Simpan data ke tabel Riwayat_kalkulator
        $data = new Riwayat_kalkulator();
        $data->kode_transaksi = 'NT' . $user_code . '-' . ($id_terakhir + 1);
        $data->kode_pengguna  = $user_code;
        $data->operasi        = $request->operasi;
        $data->hasil          = $request->hasil;
        $data->save();

        // Ambil data pajak (default 0 jika tidak ditemukan atau null)
        // $pajakk = Setting::where('role', 'ADMIN')
        // ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
        // ->select('setting.pajak')
        // ->first();

        // $pajak = ($pajakk && !is_null($pajakk->pajak)) ? ($pajakk->pajak / 100) : 0;

        // // Ambil service charge berdasarkan kode pengguna (default 0 jika tidak ditemukan atau null)
        // $chargee = Setting::where('kode_pengguna', $user_code)
        // ->select('charge')
        // ->first();

        // $servicecharge = ($chargee && !is_null($chargee->charge)) ? ($chargee->charge / 100) : 0;
        // Ambil data pajak dari ADMIN
        $pajakk = Setting::where('role', 'ADMIN')
            ->join('users', 'users.user_code', '=', 'setting.kode_pengguna')
            ->select('setting.pajak')
            ->first();

        $data['pajak'] = $pajakk->pajak ?? null; // Masukkan ke array agar sesuai dengan pola Anda

        $pajak = isset($data['pajak']) && is_numeric($data['pajak']) ? ((float)$data['pajak'] / 100) : 0;

        // Ambil data service charge berdasarkan kode pengguna
        $chargee = Setting::where('kode_pengguna', $user_code)
            ->select('charge')
            ->first();

        $data['service_charge'] = $chargee->charge ?? null;

        $servicecharge = isset($data['service_charge']) && is_numeric($data['service_charge']) ? ((float)$data['service_charge'] / 100) : 0;
        // Ambil data persen
        $persen_pajak = ($pajakk && !is_null($pajakk->pajak)) ? $pajakk->pajak : 0;
        $persen_charge = ($chargee && !is_null($chargee->charge)) ? $chargee->charge : 0;

        $toko = Profil_usaha::where('kode_usaha', $user_code)
            ->select('nama as nama_usaha', 'alamat as alamat_usaha', 'telp as telp_usaha')
            ->first();

        // Simpan data ke tabel Transaksi
        $transaksi = new Transaksi();
        $transaksi->kode_transaksi  = $data->kode_transaksi;
        $transaksi->kode_pengguna   = $user_code;
        $transaksi->jml_item     = 1;
        $transaksi->total_bayar     = $request->hasil;
        $transaksi->pajak           = $request->hasil * $pajak;
        $transaksi->service_charge  = $request->hasil * $servicecharge;
        $transaksi->save(); // Simpan data transaksi

        $riwayatTransaksi = new Detail_transaksi();
        $riwayatTransaksi->kode_transaksi = $data->kode_transaksi;
        $riwayatTransaksi->kode_pengguna = $user_code;
        $riwayatTransaksi->kode_produk = '';
        $riwayatTransaksi->nama_produk = 'kalkulator';
        $riwayatTransaksi->gambar_produk = '';
        $riwayatTransaksi->harga_produk = $request->operasi;
        $riwayatTransaksi->jml_produk = 1;
        $riwayatTransaksi->harga_sub = $request->hasil;
        $riwayatTransaksi->save();


        return response()->json([
            'message' => 'Data berhasil disimpan',
            'kode_transaksi' => $data->kode_transaksi,
            'total_bayar' => $transaksi->total_bayar,
            'pajak' => $transaksi->pajak,
            'service_charge' => $transaksi->service_charge,
        ], 201);
    }

    public function detailListRiwayatKalkulator(Request $request)
    {
        $id = $request->id;

        $data = Riwayat_kalkulator::where('id', $id)->first();

        // Cek apakah data ditemukan
        if ($data) {
            // Kembalikan respons JSON dengan data riwayat
            return response()->json([
                'status' => 'true',
                'data' => $data,
            ], 200);
        } else {
            // Jika data tidak ditemukan, kembalikan respons error
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }
    }

     public function detailRiwayatKalkulator(Request $request)
    {
        $kode_transaksi = $request->kode_transaksi;

        $data = Riwayat_kalkulator::where('kode_transaksi', $kode_transaksi)->first();

        if ($data) {
            return response()->json([
                'status' => true,   // pakai boolean biar gampang dibaca di Android
                'data'   => $data,
            ], 200);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }
    }


    public function hapusListRiwayatKalkulator(Request $request, $id)
    {
        Riwayat_kalkulator::whereId($id)->delete();
    }
    // end manj riwayat kalkulator

    public function fetchGoBizData(Request $request)
    {
        // Example of making an API call to GoBiz
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GOBIZ_CLIENT_ID'),
            'Client-Secret' => env('GOBIZ_CLIENT_SECRET'),
        ])->get(env('GOBIZ_API_URL') . '/endpoint'); // Replace with the actual endpoint

        return response()->json($response->json());
    }

    public function redirectToGobiz()
    {
        // Redirect ke URL OAuth Gobiz
        $url = 'https://auth-sandbox.gobiz.co.id/oauth/authorize?' . http_build_query([
            'client_id' => env('GOBIZ_CLIENT_ID'),
            'redirect_uri' => env('GOBIZ_REDIRECT_URI'),
            'response_type' => 'code',
            'scope' => 'basic',
        ]);

        return redirect($url);
    }

    public function handleCallback(Request $request)
    {
        $code = $request->query('code');
        $response = Http::asForm()->post('https://auth-sandbox.gobiz.co.id/oauth/token', [
            'client_id' => env('GOBIZ_CLIENT_ID'),
            'client_secret' => env('GOBIZ_CLIENT_SECRET'),
            'code' => $code,
            'redirect_uri' => env('GOBIZ_REDIRECT_URI'),
            'grant_type' => 'authorization_code',
        ]);

        $accessToken = $response->json()['access_token'];

        // Simpan token akses ke dalam session atau database untuk digunakan nanti
        session(['gobiz_access_token' => $accessToken]);

        return redirect()->route('home');
    }

    public function getBusinessInfo()
    {
        $accessToken = session('gobiz_access_token');

        $response = Http::withToken($accessToken)->get(env('GOBIZ_BASE_URL') . 'business');

        return response()->json($response->json());
    }

    // Setting Printer

    public function settingPrinter(Request $request)
    {
        $request->validate([
            'kode_pengguna' => 'required|string',
            'nama_printer' => 'nullable|string',
            'alamat_address' => 'nullable|string',
            'ukuran_kertas' => 'nullable|string',
        ]);

        $user_code = $request->kode_pengguna;

        // Ambil data setting berdasarkan kode_pengguna
        $setting_print = Setting_printer::where('kode_pengguna', $user_code)->first();

        if (!$setting_print) {
            // Jika tidak ada, buat data baru
            Setting_printer::create([
                'kode_pengguna' => $user_code,
                'nama_printer' => $request->nama_printer,
                'alamat_address' => $request->alamat_address,
                'ukuran_kertas' => $request->ukuran_kertas,
            ]);
        } else {
            // Cek perubahan
            $isChanged = false;

            if ($setting_print->nama_printer != $request->nama_printer) {
                $setting_print->nama_printer = $request->nama_printer;
                $isChanged = true;
            }

            if ($setting_print->alamat_address != $request->alamat_address) {
                $setting_print->alamat_address = $request->alamat_address;
                $isChanged = true;
            }
            if ($setting_print->ukuran_kertas != $request->ukuran_kertas) {
                $setting_print->ukuran_kertas = $request->ukuran_kertas;
                $isChanged = true;
            }

            // Simpan hanya jika ada perubahan
            if ($isChanged) {
                $setting_print->save();
            }
        }

        return response()->json([
            'status' => 'true',
            'message' => 'Print Setting berhasil diubah'
        ]);
    }

    public function getPrinterSetting(Request $request)
    {
        $request->validate([
            'kode_pengguna' => 'required|string',
        ]);

        $user_code = $request->kode_pengguna;

        $setting = Setting_printer::where('kode_pengguna', $user_code)->first();

        if (!$setting) {
            return response()->json([
                'status' => false,
                'message' => 'Setting printer tidak ditemukan',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil data setting printer',
            'data' => $setting
        ]);
    }


    // Ubah persen pajak dan service charger

    // lihat pajak dan service charger sistem untuk bapenda
    public function getServiceCharge(Request $request)
    {
        $user_code = $request->kode_pengguna;

        $setting = Setting::where('kode_pengguna', $user_code)->first();

        if (!$setting) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
                'charge' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Berhasil mengambil data',
            'charge' => $setting->charge
        ]);
    }


    public function ubahPajakCharger(Request $request)
    {
        $user_code = $request->kode_pengguna;

        // Ambil data setting berdasarkan kode_pengguna
        $setting = Setting::where('kode_pengguna', $user_code)->first();

        if (!$setting) {
            // Jika tidak ada, buat data baru
            Setting::create([
                'kode_pengguna' => $user_code,
                // 'pajak' => $request->pajak,
                'charge' => $request->charge,
            ]);
        } else {
            // Cek perubahan
            $isChanged = false;

            // if ($setting->pajak != $request->pajak) {
            //     $setting->pajak = $request->pajak;
            //     $isChanged = true;
            // }

            if ($setting->charge != $request->charge) {
                $setting->charge = $request->charge;
                $isChanged = true;
            }

            // Simpan hanya jika ada perubahan
            if ($isChanged) {
                $setting->save();
            }
        }

        return response()->json([
            'status' => 'true',
            'message' => 'Pajak dan Service Charge berhasil diubah'
        ]);
    }

    // API Kelola Kas

    public function listKelolaKas(Request $request)
    {
        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request

        $kas = Kas::where('kode_pengguna', $userCode)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($kas->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Data kas tidak ada.',
                'data' => []
            ], 404); // Bisa juga pakai 200 jika tetap dianggap sukses
        }
        $formattedKas = $kas->map(function ($item) {
            return [
                'id' => $item->id,
                'kode_pengguna' => $item->kode_pengguna,
                'uang_kas' => $item->uang_kas ?? 0,
                'income' => $item->income ?? 0,
                'pemasukan' => $item->pemasukan ?? 0,
                'pengeluaran' => $item->pengeluaran ?? 0,
                'total' => $item->total ?? 0,
                'uang_real_tunai' => $item->uang_real_tunai ?? 0,
                'uang_real_non_tunai' => $item->uang_real_non_tunai ?? 0,
                'uang_sisa' => $item->uang_sisa ?? 0,
                'keterangan_uang_sisa' => $item->keterangan_uang_sisa,
                'tanggal' => Carbon::parse($item->created_at)->locale('id')->translatedFormat('l, d-m-Y H:i:s'),
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Semua data kas berhasil diambil.',
            'data' => $formattedKas
        ], 200);
    }

    public function simpanKelolaKas(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'kode_pengguna' => 'required|string',
            'uang_kas' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request
        $today = now()->toDateString(); // Format tanggal hari ini (YYYY-MM-DD)

        // Cek apakah user sudah input uang kas hari ini
        $existingKas = Kas::where('kode_pengguna', $userCode)
            ->whereDate('created_at', $today)
            ->exists();

        if ($existingKas) {
            return response()->json([
                'status' => false,
                'message' => 'Anda sudah menginput uang kas hari ini.'
            ], 409); // 409 Conflict
        }

        // Simpan data kas
        $kas = Kas::create([
            'kode_pengguna' => $userCode,
            'uang_kas' => $request->uang_kas,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data kas berhasil ditambahkan',
            'data' => $kas
        ], 201); // 201 Created
    }

    public function getKasDetail(Request $request, $id)
    {
        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request
        $kas_id = $id;

        // Ambil kas terbaru milik pengguna
        $kas = Kas::where('kode_pengguna', $userCode)->latest()->first();

        // Ambil list pemasukan & pengeluaran berdasarkan kas_id
        $pemasukan = Pemasukan::where('kode_pengguna', $userCode)
            ->where('kas_id', $kas_id)
            ->get();

        $pengeluaran = Pengeluaran::where('kode_pengguna', $userCode)
            ->where('kas_id', $kas_id)
            ->get();

        // Hitung total income dari transaksi hari ini
        $income = Transaksi::where('kode_pengguna', $userCode)
            ->whereDate('created_at', now()->toDateString())
            ->sum('total_bayar');

        // Total pemasukan dan pengeluaran
        $getPemasukan = $pemasukan->sum('jumlah');
        $getPengeluaran = $pengeluaran->sum('jumlah');

        return response()->json([
            'status' => true,
            'message' => 'Detail kas berhasil diambil.',
            'data' => [
                'kas' => $kas,
                'kas_id' => $kas_id,
                'income' => $income,
                'total_pemasukan' => $getPemasukan,
                'total_pengeluaran' => $getPengeluaran,
                'pemasukan_list' => $pemasukan,
                'pengeluaran_list' => $pengeluaran,
            ]
        ]);
    }

    public function simpanFullKas(Request $request)
    {
        // Validasi input menggunakan Validator
        $validator = Validator::make($request->all(), [
            'income' => 'required|numeric',
            'pemasukan' => 'required|numeric',
            'pengeluaran' => 'required|numeric',
            'total' => 'required|numeric',
            'uang_real_tunai' => 'required|numeric',
            // 'uang_real_non_tunai' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Simpan atau perbarui data kas
        $kas = Kas::updateOrCreate(
            ['id' => $request->id], // Update jika ID ada, buat baru jika tidak
            [
                'income' => $request->income,
                'pemasukan' => $request->pemasukan,
                'pengeluaran' => $request->pengeluaran,
                'total' => $request->total,
                'uang_real_tunai' => $request->uang_real_tunai,
                // 'uang_real_non_tunai' => $request->uang_real_non_tunai ?? 0,
                'uang_sisa' => $request->uang_sisa,
                'keterangan_uang_sisa' => $request->keterangan_uang_sisa,
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan atau diperbarui!',
            'data' => $kas
        ], $request->id ? 200 : 201); // 200 jika update, 201 jika create
    }

    public function cetakKasDetail(Request $request, $id)
    {
        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request
        $cetakKas = Kas::where('kode_pengguna', $userCode)
            ->where('id', $id)
            ->first();

        if (!$cetakKas) {
            return response()->json([
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        $pdf = PDF::loadView('kas.cetakKelolaKas', ['data' => $cetakKas])
            ->setOptions(['defaultFont' => 'sans-serif']);

        $pdfContent = $pdf->output();

        return response($pdfContent, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="Kas.pdf"');
    }

    public function cetakKasBulanan(Request $request)
    {
        if (!$request->has('bulan')) {
            return response()->json(['message' => 'Parameter "bulan" diperlukan.'], 422);
        }
        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request
        try {
            $bulanMonth = Carbon::parse($request->bulan)->translatedFormat('F Y');
            $tahun = substr($request->bulan, 0, 4);
            $bulan = substr($request->bulan, 5, 2);

            $tgl_awal = date('Y-m-01', strtotime("$tahun-$bulan-01"));
            $tgl_akhir = date('Y-m-t', strtotime("$tahun-$bulan-01"));

            $cetakKelolaKas = Kas::where('kode_pengguna', $userCode)
                ->whereBetween(DB::raw('date(created_at)'), [$tgl_awal, $tgl_akhir])
                ->get();

            $getNamaUsaha = User::where('user_code', $userCode)
                ->join('profil_usaha', 'profil_usaha.kode_usaha', '=', 'users.user_code')
                ->select('profil_usaha.nama as nama_usaha')
                ->first();

            $namaUsaha = $getNamaUsaha->nama_usaha ?? 'Usaha';

            $pdf = PDF::loadView('kas.cetakKelolaKasBulan', [
                'data' => $cetakKelolaKas,
                'month' => $bulanMonth,
                'namaUsaha' => $namaUsaha
            ])
                ->setPaper('a4', 'landscape')
                ->setOptions(['defaultFont' => 'sans-serif']);

            $pdfContent = $pdf->output();

            return response($pdfContent, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="Kas Bulan ' . $bulanMonth . '.pdf"');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal membuat PDF', 'error' => $e->getMessage()], 500);
        }
    }

    // Pemasukan Kas
    public function simpanPemasukanKas(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'keterangan' => 'required|string',
            'jumlah' => 'required|numeric|min:1',
            'kas_id' => 'required|exists:kas,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request
        // Simpan data pemasukan
        $pemasukan = Pemasukan::create([
            'kode_pengguna' => $userCode,
            'kas_id' => $request->kas_id,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pemasukan berhasil ditambahkan!',
            'data' => $pemasukan
        ], 201); // 201 Created
    }

    public function hapusPemasukan(Request $request, $id)
    {
        $pemasukan = Pemasukan::find($id);

        if (!$pemasukan) {
            return response()->json([
                'status' => false,
                'message' => 'Data pemasukan tidak ditemukan.'
            ], 404);
        }

        $pemasukan->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data pemasukan berhasil dihapus.'
        ], 200);
    }
    // Pengeluaran Kas
    public function simpanPengeluaranKas(Request $request)
    {
        // Validasi data input
        $validator = Validator::make($request->all(), [
            'keterangan' => 'required|string',
            'jumlah' => 'required|numeric|min:1',
            'kas_id' => 'required|exists:kas,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $userCode = $request->kode_pengguna; // Ambil kode pengguna dari request
        // Simpan data pengeluaran
        $pengeluaran = Pengeluaran::create([
            'kode_pengguna' => $userCode,
            'kas_id' => $request->kas_id,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pengeluaran berhasil ditambahkan!',
            'data' => $pengeluaran
        ], 201); // 201 Created
    }

    public function hapusPengeluaran(Request $request, $id)
    {
        $pengeluaran = Pengeluaran::find($id);

        if (!$pengeluaran) {
            return response()->json([
                'status' => false,
                'message' => 'Data pengeluaran tidak ditemukan.'
            ], 404);
        }

        $pengeluaran->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data pengeluaran berhasil dihapus.'
        ], 200);
    }
    // End Kelola Kas

}
