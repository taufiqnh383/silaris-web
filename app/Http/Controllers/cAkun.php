<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Modal\Hapus_akun;
use App\Modal\Profil_usaha;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use PDF;

class cAkun extends Controller
{

/* controller admin */
public function simpan_permohonan_hapusAkun(Request $request){

    $nama_pemilik   = $request->nama_pemilik;
    $nama_usaha     = $request->nama_usaha;

    // dd($nama_pemilik);

    $cekProfil = Profil_usaha::where('nama', $nama_usaha)->get();

    // dd($cekProfil->count());
    if($cekProfil->count() > 0){
        foreach($cekProfil as $valueProfil){
            $kode_pengguna = $valueProfil->kode_usaha;
            // dd($kode_pengguna);
            $cekUser = User::where('name', $nama_pemilik)->get();
            if($cekUser->count() > 0){
                foreach($cekUser as $valueUser){
                    $kode_pengguna2 = $valueUser->user_code;
                    if($kode_pengguna == $kode_pengguna2){

                        $sHapusAkun = new Hapus_akun();
                        $sHapusAkun->kode_pengguna  = $valueUser->user_code;
                        $sHapusAkun->nama_pemilik   = $valueUser->name;
                        $sHapusAkun->nama_usaha     = $valueProfil->nama;
                        $sHapusAkun->email          = $request->email;
                        $sHapusAkun->telp           = $request->telp;
                        $sHapusAkun->alasan         = $request->alasan;

                        $sHapusAkun->save();
                        return redirect(route('hapus_akun'))->with('success', 'Berhasil terkirim, mohon tunggu informasi selanjutnya.');
                    }
                }
            }else{
                return redirect(route('hapus_akun'))->with('errorHapusAkun', 'Data yang Anda masukkan tidak ditemukan.');
            }
        }
    }else{
        return redirect(route('hapus_akun'))->with('errorHapusAkun', 'Data yang Anda masukkan tidak ditemukan.');
    }
    // $data = Kategori::orderByDesc('id')->get();
    // return view('kelolaProduk.kategori.list_kategori')->with(['dataKategori' => $data]);
}

}
