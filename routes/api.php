<?php

use App\Http\Controllers\API\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// login
Route::middleware('guest')->post('/login', 'API\Controller@login')->name('login');

Route::post('/simpanRegister', 'API\Controller@simpanRegister')->name('simpanRegister');

Route::post('/detailAkun', 'API\Controller@detail_akun')->name('detailAkun');

Route::post('/listProduk', 'API\Controller@list_produk')->name('listProduk');
Route::post('/listMakanan', 'API\Controller@list_makanan')->name('listMakanan');
Route::post('/listMinuman', 'API\Controller@list_minuman')->name('listMinuman');
Route::post('/riwayatTransaksi', 'API\Controller@riwayat_transaksi')->name('riwayatTransaksi');
Route::post('/detailTransaksi', 'API\Controller@detail_transaksi')->name('detailTransaksi');

Route::post('/penyesuaianPersediaan', 'API\Controller@penyesuaianPersediaan')->name('penyesuaianPersediaan');
Route::post('/ubahPenyesuaian', 'API\Controller@ubahPenyesuaian')->name('ubahPenyesuaian');
Route::post('/simpanPenyesuaian', 'API\Controller@simpanPenyesuaian')->name('simpanPenyesuaian');
Route::delete('/hapusPenyesuaian/{id}', 'API\Controller@hapusPenyesuaian')->name('hapusPenyesuaian');

Route::post('/listBahanbaku', 'API\Controller@listBahanbaku')->name('listBahanbaku');
Route::post('/ubahBahanbaku', 'API\Controller@ubahBahanbaku')->name('ubahBahanbaku');
Route::post('/simpanBahanbaku', 'API\Controller@simpanBahanbaku')->name('simpanBahanbaku');
Route::delete('/hapusBahanbaku/{id}', 'API\Controller@hapusBahanbaku')->name('hapusBahanbaku');

Route::post('/simpanDetailTransaksi', 'API\Controller@simpanDetailTransaksi')->name('simpanDetailTransaksi');
Route::post('/simpanTransaksi', 'API\Controller@simpanTransaksi')->name('simpanTransaksi');

Route::post('/ubahJumlahProduk', 'API\Controller@ubahJumlahProduk')->name('ubahJumlahProduk');

Route::post('/listKeranjang', 'API\Controller@listKeranjang')->name('listKeranjang');
Route::delete('/hapusListKeranjang/{id}', 'API\Controller@hapusListKeranjang')->name('hapusListKeranjang');
Route::post('/ubahListKeranjang', 'API\Controller@ubahListKeranjang')->name('ubahListKeranjang');
Route::post('/cekBayar', 'API\Controller@cekBayar')->name('cekBayar');

Route::post('/listPenjualan', 'API\Controller@listPenjualan')->name('listPenjualan');
Route::post('/detailListPenjualan', 'API\Controller@detailListPenjualan')->name('detailListPenjualan');
Route::delete('/hapusListPenjualan/{kode_transaksi}', 'API\Controller@hapusPenjualan')->name('hapusPenjualan');

Route::post('/lihatLaporanHarian', 'API\Controller@lihatLaporanHarian')->name('lihatLaporanHarian');
Route::post('/cetakLaporanHarian', 'API\Controller@cetakLaporanHarian')->name('cetakLaporanHarian');

Route::post('/lihatLaporanPeriode', 'API\Controller@lihatLaporanPeriode')->name('lihatLaporanPeriode');
Route::post('/detailListLaporanPeriode', 'API\Controller@detailListLaporanPeriode')->name('detailListLaporanPeriode');
Route::post('/lihatDetailLaporanPeriode', 'API\Controller@lihatDetailLaporanPeriode')->name('lihatDetailLaporanPeriode');
Route::post('/listTransaksiLaporanPeriode', 'API\Controller@listTransaksiLaporanPeriode')->name('listTransaksiLaporanPeriode');
Route::post('/cetakLaporanPeriode', 'API\Controller@cetakLaporanPeriode')->name('cetakLaporanPeriode');

Route::post('/simpanDetTransaksiKal', 'API\Controller@simpanDetTransaksiKal')->name('simpanDetTransaksiKal');

Route::post('/simpanProduk', 'API\Controller@simpanProduk')->name('simpanProduk');
Route::post('/ubahProduk', 'API\Controller@ubahProduk')->name('ubahProduk');
Route::delete('/hapusProduk/{id}', 'API\Controller@hapusProduk')->name('hapusProduk');

Route::post('/simpanPeralatan', 'API\Controller@simpanPeralatan')->name('simpanPeralatan');
Route::post('/listPeralatan', 'API\Controller@list_peralatan')->name('listPeralatan');
Route::post('/ubahPeralatan', 'API\Controller@ubahPeralatan')->name('ubahPeralatan');
Route::delete('/hapusPeralatan/{id}', 'API\Controller@hapusPeralatan')->name('hapusPeralatan');

Route::post('/listKategori', 'API\Controller@listKategori')->name('listKategori');
Route::post('/simpanKategori', 'API\Controller@simpanKategori')->name('simpanKategori');
Route::post('/ubahKategori', 'API\Controller@ubahKategori')->name('ubahKategori');
Route::delete('/hapusKategori/{id}', 'API\Controller@hapusKategori')->name('hapusKategori');

Route::post('/pageOutlet', 'API\Controller@pageOutlet')->name('pageOutlet');
Route::post('/ubahOutlet', 'API\Controller@ubahOutlet')->name('ubahOutlet');

Route::get('/catalog', 'API\Controller@catalog')->name('catalog');

Route::post('/listRiwayatKalkulator', 'API\Controller@listRiwayatKalkulator')->name('listRiwayatKalkulator');
Route::post('/simpanRiwayatKalkulator', 'API\Controller@simpanRiwayatKalkulator')->name('simpanRiwayatKalkulator');
Route::post('/detailListRiwayatKalkulator', 'API\Controller@detailListRiwayatKalkulator')->name('detailListRiwayatKalkulator');
Route::post('/detailRiwayatKalkulator', 'API\Controller@detailRiwayatKalkulator')->name('detailRiwayatKalkulator');
Route::delete('/hapusListRiwayatKalkulator/{id}', 'API\Controller@hapusListRiwayatKalkulator')->name('hapusListRiwayatKalkulator');

Route::post('/listSatuan', 'API\Controller@list_satuan')->name('listSatuan');

Route::get('/waitingAcceptance', 'API\Controller@waitingAcceptance')->name('waitingAcceptance');

// Ubah pajak dan service charger
Route::get('/getServiceCharge', 'API\Controller@getServiceCharge')->name('getServiceCharge');
Route::post('/ubahPajakCharger', 'API\Controller@ubahPajakCharger')->name('ubahPajakCharger');

// Setting Printer
Route::post('/settingPrinter', 'API\Controller@settingPrinter')->name('settingPrinter');
Route::get('/getPrinterSetting', 'API\Controller@getPrinterSetting')->name('getPrinterSetting');

// Kelola Kas
Route::get('/listKelolaKas', [Controller::class, 'listKelolaKas']);
Route::post('/kelolaKas', [Controller::class, 'simpanKelolaKas']);
Route::post('/fullKelola-kas/simpan', [Controller::class, 'simpanFullKas']);
Route::get('/cetakKas/{id}', [Controller::class, 'cetakKasDetail']);
Route::post('/cetakKasBulanan', [Controller::class, 'cetakKasBulanan']);
Route::get('/getKasDetail/{id}', [Controller::class, 'getKasDetail']);
    // Kelola Pemasukan dan pengeluaran Kas
    Route::post('/pemasukan-kas', [Controller::class, 'simpanPemasukanKas']);
    Route::delete('/hapusPemasukan/{id}', [Controller::class, 'hapusPemasukan']);
    Route::post('/pengeluaran-kas', [Controller::class, 'simpanPengeluaranKas']);
    Route::delete('/hapusPengeluaran/{id}', [Controller::class, 'hapusPengeluaran']);

// Kelola Kas


// Route::get('/gobiz/auth', function () {
//     $clientId = env('GOBIZ_CLIENT_ID');
//     $redirectUri = env('GOBIZ_REDIRECT_URI');
//     $authUrl = env('GOBIZ_BASE_URL') . "/oauth/authorize?client_id={$clientId}&redirect_uri={$redirectUri}&response_type=code";

//     return response()->json(['auth_url' => $authUrl]);
// });

// Route::get('/gobiz/callback', function (Request $request) {
//     $code = $request->query('code');

//     $response = Http::post(env('GOBIZ_BASE_URL') . '/oauth/token', [
//         'client_id' => env('GOBIZ_CLIENT_ID'),
//         'client_secret' => env('GOBIZ_CLIENT_SECRET'),
//         'code' => $code,
//         'grant_type' => 'authorization_code',
//         'redirect_uri' => env('GOBIZ_REDIRECT_URI'),
//     ]);

//     return $response->json();
// });

// Route::get('/gobiz/resource', function (Request $request) {
//     $accessToken = $request->header('Authorization');

//     $response = Http::withToken($accessToken)->get(env('GOBIZ_BASE_URL') . '/resource');

//     return $response->json();
// });

// Route::get('/gobiz', [GoBizController::class, 'fetchGoBizData']);
