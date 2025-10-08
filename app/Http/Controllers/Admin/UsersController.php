<?php

namespace App\Http\Controllers\Admin;

use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller as BaseController;
use App\Modal\Bahan_baku;
use App\Modal\Detail_transaksi;
use App\Modal\Kas;
use App\Modal\Kategori;
use App\Modal\Pemasukan;
use App\Modal\Pengeluaran;
use App\Modal\Penyesuaian_persediaan;
use App\Modal\Produk;
use App\Modal\Profil_usaha;
use App\Modal\Riwayat_kalkulator;
use App\Modal\Setting;
use App\Modal\Setting_printer;
use App\Modal\Transaksi;

class UsersController extends BaseController
{

    public function getUser()
    {
        // $dataUsers = User::all();
        $dataUsers = User::where('users.role', 'SILARIS')
        ->join('profil_usaha', 'users.user_code', '=', 'profil_usaha.kode_usaha')
        ->select('users.*', 'profil_usaha.nama as nama_usaha', 'profil_usaha.alamat as alamat_usaha', 'profil_usaha.telp as telp', 'profil_usaha.kota as kota', 'profil_usaha.npwp as npwp')
        ->get();


        // dd($dataUsers);
        return view('adminSilaris.users_akun.users')->with([
            'dataUsers' => $dataUsers
        ]);
    }
    public function ubah_statusAkun(Request $request)
    {
        // dd($request->all());
        $user = User::find($request->id);

        if ($user) {
            // Update status akun berdasarkan checkbox
            $user->status_akun = $request->has('status_akun') ? 'aktif' : 'nonaktif';
            $user->save();

            return redirect()->back()->with('success', 'Status akun berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'User tidak ditemukan.');
    }

    public function ubah_akun(Request $request)
    {
        // dd($request->all());

        // Ambil data berdasarkan ID
        $user = User::findOrFail($request->id);

        // Lakukan update data
        if ($user) {
            $user->name = $request->name;
            $user->no_hp = $request->no_hp;
            $user->email = $request->email;
            $user->username = $request->username;
            // Cek apakah password diisi
            if ($request->filled('password')) {
                $user->password = bcrypt($request->password);
            }
            $user->save();

            return redirect()->back()->with('success', 'Data akun berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'User tidak ditemukan.');
    }

    public function hapus_akun(Request $request)
{
    // dd($request->all());
    // Cari user berdasarkan user_code
    $user = User::where('user_code', $request->user_code)->first();

    if ($user) {
        // Cari dan hapus profile usaha berdasarkan kode_usaha yang sesuai dengan user_code
        Profil_usaha::where('kode_usaha', $user->user_code)->delete();
        Kategori::where('kode_pengguna', $user->user_code)->delete();
        Produk::where('kode_pengguna', $user->user_code)->delete();
        Bahan_baku::where('kode_pengguna', $user->user_code)->delete();
        Penyesuaian_persediaan::where('kode_pengguna', $user->user_code)->delete();
        Transaksi::where('kode_pengguna', $user->user_code)->delete();
        Detail_transaksi::where('kode_pengguna', $user->user_code)->delete();
        Riwayat_kalkulator::where('kode_pengguna', $user->user_code)->delete();
        Kas::where('kode_pengguna', $user->user_code)->delete();
        Pemasukan::where('kode_pengguna', $user->user_code)->delete();
        Pengeluaran::where('kode_pengguna', $user->user_code)->delete();
        Setting_printer::where('kode_pengguna', $user->user_code)->delete();
        Setting::where('kode_pengguna', $user->user_code)->delete();
        // Hapus user setelah profile usaha terhapus
        $user->delete();



        return redirect()->back()->with('success', 'Data akun dan profil usaha berhasil dihapus!');
    }

    return redirect()->back()->with('error', 'User tidak ditemukan.');
    }

}
