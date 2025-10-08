<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller as BaseController;
use App\Modal\Setting;

class cSetting extends BaseController
{
    public function settingSilaris(Request $request){

        $setting = Setting::where('kode_pengguna', Auth::user()->user_code)->first();

        return view('setting.pageSetting')->with('setting', $setting);
    }

    public function simpanSetting(Request $request){
        // Ambil kode pengguna dari pengguna yang sedang login
        $kodePengguna = Auth::user()->user_code;

        // Gunakan fungsi updateOrCreate untuk mencari data berdasarkan kode_pengguna
        Setting::updateOrCreate(
            ['kode_pengguna' => $kodePengguna], // Kondisi pencarian
            [
                'kode_pengguna' => $kodePengguna,
                'charge' => $request->charge,
            ] // Data yang akan diperbarui atau ditambahkan
        );

        // Redirect ke halaman pengaturan dengan pesan sukses
        return redirect(route('settingSilaris'))->with('success', 'Update Setting berhasil.');
    }
}
