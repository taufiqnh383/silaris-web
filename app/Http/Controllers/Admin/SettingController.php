<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller as BaseController;
use App\Modal\Setting;

class SettingController extends BaseController
{
    public function settingAdmin(Request $request){

        $setting = Setting::where('kode_pengguna', Auth::user()->user_code)->first();

        return view('adminSilaris.setting.pageSetting')->with('setting', $setting);
    }

    public function simpanSetting(Request $request){
        // Ambil kode pengguna dari pengguna yang sedang login
        $kodePengguna = Auth::user()->user_code;

        // Gunakan fungsi updateOrCreate untuk mencari data berdasarkan kode_pengguna
        Setting::updateOrCreate(
            ['kode_pengguna' => $kodePengguna], // Kondisi pencarian
            [
                'kode_pengguna' => $kodePengguna,
                'pajak' => $request->pajak,
            ] // Data yang akan diperbarui atau ditambahkan
        );

        // Redirect ke halaman pengaturan dengan pesan sukses
        return redirect(route('settingAdmin'))->with('success', 'Update Setting berhasil.');
    }
}
