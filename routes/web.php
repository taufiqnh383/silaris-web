<?php

use App\Http\Controllers\cPrinter;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GobizController;
use App\Http\Controllers\PrintController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Auth::routes(['login'=>false]);

Route::get('/', function () {
    return view('home');
});

// Route::view('/welcome', 'welcome')->middleware('auth')->name('index');
Route::get('/welcome', 'cDashboard@dashboard')->middleware('auth')->name('index');
Route::view('/home', 'home')->name('home');

/* Login */
Route::view('/login', 'form_login')->name('login');
Route::middleware('guest')->post('/login', 'Credential@login')->name('login');
Route::get('/logout', 'Credential@logout')->middleware('auth')->name('logout');

/* END Login */

/* ADMIN SILARIS */
// Dashboard
Route::get('/home-admin', 'Admin\DashboardController@homeAdmin')->middleware(['auth', 'mAdmin'])->name('homeAdmin');
Route::get('/transactions/summary', 'Admin\DashboardController@getTransactionSummary')->middleware(['auth', 'mAdmin'])->name('getTransactionSummary');

Route::get('/transactions/latest', 'Admin\DashboardController@getLatestTransactions')->middleware(['auth', 'mAdmin'])->name('getLatestTransactions');
Route::get('/transactions/top-pendapatan', 'Admin\DashboardController@topPendapatan')->middleware(['auth', 'mAdmin'])->name('topPendapatan');

// Pengguna / Toko
Route::post('/update-toko/{user_code}', 'Admin\PenggunaSilarisController@ubah_toko')->middleware(['auth', 'mAdmin'])->name('update.dataToko');
Route::get('/user-silaris', 'Admin\PenggunaSilarisController@indexPengguna')->middleware(['auth', 'mAdmin'])->name('userSilaris');
Route::get('/bulanTransaksi-silaris/{user_code}', 'Admin\PenggunaSilarisController@getBulanTransaksi')->middleware(['auth', 'mAdmin'])->name('getBulanTransaksi');
Route::get('/detailTransaksi-silaris/{user_code}/{bulan}/{tahun}', 'Admin\PenggunaSilarisController@detail_transaksi')->middleware(['auth', 'mAdmin'])->name('detail_transaksi_silaris');
Route::get('/cetakTransaksiBulan-silaris/{user_code}/{bulan}/{tahun}', 'Admin\PenggunaSilarisController@cetak_transaksi_bulan')->middleware(['auth', 'mAdmin'])->name('cetak_transaksi_bulan');
Route::get('/transaksiperDetail-silaris/{kode_transaksi}', 'Admin\PenggunaSilarisController@transaksiperDetail')->middleware(['auth', 'mAdmin'])->name('transaksiperDetail');
Route::get('/cetaktiapTransaksi-silaris/{kode_transaksi}', 'Admin\PenggunaSilarisController@cetak_tiapTransaksi')->middleware(['auth', 'mAdmin'])->name('cetak_tiapTransaksi');


Route::get('/users-transaction-day/{user_code}', 'Admin\PenggunaSilarisController@transaksiperDay')->middleware(['auth', 'mAdmin'])->name('transaksiperDay');
Route::get('/transaksiAll-silaris/{bulan}/{tahun}', 'Admin\PenggunaSilarisController@detailTransaksiAll')->middleware(['auth', 'mAdmin'])->name('detailTransaksiAll');
Route::get('/transaksiAllhari-silaris', 'Admin\PenggunaSilarisController@detailTransaksiAllHari')->middleware(['auth', 'mAdmin'])->name('detailTransaksiAllHari');


    // Users Akun
    Route::get('/users-akun-admin', 'Admin\UsersController@getUser')->middleware(['auth', 'mAdmin'])->name('usersAkunAdmin');
    Route::post('/update-status', 'Admin\UsersController@ubah_statusAkun')->middleware(['auth', 'mAdmin'])->name('update.status');
    Route::post('/update-akun/{id}', 'Admin\UsersController@ubah_akun')->middleware(['auth', 'mAdmin'])->name('update.akun');
    Route::delete('/hapus_users/{user_code}', 'Admin\UsersController@hapus_akun')->middleware(['auth', 'mAdmin'])->name('hapus_users');

    // Setting
    Route::get('/setting-admin', 'Admin\SettingController@settingAdmin')->middleware(['auth', 'mAdmin'])->name('settingAdmin');
    Route::post('/simpanSetting-admin', 'Admin\SettingController@simpanSetting')->middleware(['auth', 'mAdmin'])->name('simpanSetting');
/* END ADMIN SILARIS */

// Users
// Chart dashboard
Route::get('/transactions/summarySilaris', 'cDashboard@getTransactionSummary')->name('getTransactionsummarySilaris');
Route::get('/transactions/latestSilaris', 'cDashboard@getLatestTransactions')->middleware(['auth'])->name('getLatestTransactionsSilaris');
Route::get('/transactions/statistic', 'cDashboard@showStatistic')->middleware(['auth'])->name('showStatistic');
Route::get('/transactions/favorit', 'cDashboard@getMenuFavorit')->middleware(['auth'])->name('getMenuFavorit');
Route::get('/view/kategori', 'cDashboard@getKategori')->middleware(['auth'])->name('getKategori');

/* Kelola persediaan */
Route::get('/data_penyesuaian_persediaan', 'cPersediaan@data_penyesuaian_persediaan')->name('data_penyesuaian_persediaan');
Route::post('/simpan_penyesuaian_persediaan', 'cPersediaan@simpan_penyesuaian_persediaan')->middleware(['auth'])->name('simpan_penyesuaian_persediaan');
Route::post('/ubah_persediaan/{id}', 'cPersediaan@ubah_penyesuaian_persediaan')->name('ubah_persediaan');
Route::delete('/hapus_persediaan/{id}', 'cPersediaan@hapus_persediaan')->name('hapus_persediaan');

Route::get('/list_bahanBaku', 'cPersediaan@list_bahanBaku')->middleware(['auth'])->name('list_bahanBaku');
Route::get('/kelola_bahanBaku/{id}', 'cPersediaan@kelola_bahanBaku')->middleware(['auth'])->name('kelola_bahanBaku');
Route::post('/simpan_bahanBaku', 'cPersediaan@simpan_bahanBaku')->middleware(['auth'])->name('simpan_bahanBaku');
Route::post('/simpan_stok', 'cPersediaan@simpan_stok')->middleware(['auth'])->name('simpan_stok');
Route::get('/cetak_perKode/{kodeProduk}', 'cPersediaan@cetak_perKode')->middleware(['auth'])->name('cetak_perKode');
Route::post('/ubah_bahanBaku/{id}', 'cPersediaan@ubah_bahanBaku')->name('ubah_bahanBaku');
Route::delete('/hapus_bahanBaku/{id}', 'cPersediaan@hapus_bahanBaku')->name('hapus_bahanBaku');

Route::get('/list_peralatan', 'cPersediaan@list_peralatan')->middleware(['auth'])->name('list_peralatan');
Route::post('/simpan_peralatan', 'cPersediaan@simpan_peralatan')->middleware(['auth'])->name('simpan_peralatan');
Route::post('/ubah_peralatan/{id}', 'cPersediaan@ubah_peralatan')->name('ubah_peralatan');
Route::delete('/hapus_peralatan/{id}', 'cPersediaan@hapus_peralatan')->name('hapus_peralatan');
/* END Kelola persediaan */

/* Kelola produk */
// Route::view('/kelola_produk', 'kelolaProduk.kelola_produk')->name('kelola_produk');
Route::view('/kelola_produk', 'cProduk@list_produk')->name('kelola_produk');

/* Kategori */
Route::get('/list_kategori', 'cKategori@list_kategori')->middleware(['auth'])->name('list_kategori');
Route::post('/simpan_kategori', 'cKategori@simpan_kategori')->middleware(['auth'])->name('simpan_kategori');
Route::post('/ubah_kategori', 'cKategori@ubah_kategori')->middleware(['auth'])->name('ubah_kategori');
Route::delete('/hapus_kategori/{id}', 'cKategori@hapus_kategori')->middleware(['auth'])->name('hapus_kategori');
/* END Kategori */

/* Produk */
Route::get('/list_produk', 'cProduk@list_produk')->middleware(['auth'])->name('list_produk');
Route::view('/tambah_produk', 'kelolaProduk.produk.tambah_produk')->middleware(['auth'])->name('tambah_produk');
Route::post('/simpan_produk', 'cProduk@simpan_produk')->middleware(['auth'])->name('simpan_produk');
Route::post('/ubah_produk/{id}', 'cProduk@ubah_produk')->middleware(['auth'])->name('ubah_produk');
Route::delete('/hapus_produk/{id}', 'cProduk@hapus_produk')->middleware(['auth'])->name('hapus_produk');

Route::post('/ubah_produkMakanan/{id}', 'cProduk@ubah_produkMakanan')->middleware(['auth'])->name('ubah_produkMakanan');

/* makanan minuman */
Route::get('/list_makanan', 'cProduk@list_makanan')->name('list_makanan');
Route::get('/list_minuman', 'cProduk@list_minuman')->name('list_minuman');
/* end makanan minuman */

/* END Produk */

/* Transaksi */
// Route::view('/form_transaksi', 'transaksi.form_transaksi')->name('form_transaksi');
Route::get('/form_transaksi', 'cTransaksi@list_produk')->name('form_transaksi');
Route::view('/form_transaksiK', 'transaksi.form_transaksiK')->name('form_transaksiK');
Route::post('/simpan_detailTransaksi', 'cTransaksi@simpan_detailTransaksi')->middleware(['auth'])->name('simpan_detailTransaksi');
Route::post('/simpan_transaksi', 'cTransaksi@simpan_transaksi')->middleware(['auth'])->name('simpan_transaksi');

/* kalkulator */
Route::post('/simpan_itemKalk', 'cTransaksi@simpan_itemKalk')->middleware(['auth'])->name('simpan_itemKalk');
/* end kalkulator */

Route::get('/form_kalkulator', 'cTransaksi@list_produkK')->name('form_kalkulator');

/* keranjang */

/* end keranjang */

/* END Transaksi */

/* Riwayat transaksi */
Route::get('/riwayat_transaksi', 'cRiwayatTransaksi@list_riwayat')->name('riwayat_transaksi');
Route::get('/detailTransaksi/{id}', 'cRiwayatTransaksi@detail_transaksi')->name('detail_transaksi');
Route::get('/cetak_transaksi', 'cRiwayatTransaksi@cetak_transaksi')->name('cetak_transaksi');
Route::delete('/hapus_riwayat_transaksi/{kode_transaksi}', 'cRiwayatTransaksi@hapus_riwayat_transaksi')->name('hapus_riwayat_transaksi');
/* END Riwayat transaksi */

/* Laporan */
Route::view('/form_laporan', 'laporan.form_laporan')->name('form_laporan');
Route::post('/lihat_laporan', 'cLaporan@lihat_laporan')->name('lihat_laporan');
Route::post('/lihat_laporanPeriodeDetail', 'cLaporan@lihat_laporanPeriodeDetail')->name('lihat_laporanPeriodeDetail');
Route::get('/detail_transaksi/{id}', 'cLaporan@detail_transaksi')->middleware(['auth'])->name('detail_transaksi');
Route::get('/cetak_laporan', 'cLaporan@cetak_laporan')->name('cetak_laporan');
Route::get('/cetak_laporanPeriodeDetail', 'cLaporan@cetak_laporanPeriodeDetail')->name('cetak_laporanPeriodeDetail');

Route::view('/form_laporanHarian', 'laporan.form_laporanHarian')->middleware(['auth'])->name('form_laporanHarian');
Route::post('/lihat_laporanHarian', 'cLaporan@lihat_laporanHarian')->name('lihat_laporanHarian');

Route::get('/cetak_laporanHarian', 'cLaporan@cetak_laporanHarian')->name('cetak_laporanHarian');

Route::view('/form_laporanMingguan', 'laporan.form_laporanMingguan')->middleware(['auth'])->name('form_laporanMingguan');
Route::post('/lihat_laporanMingguan', 'cLaporan@lihat_laporanMingguan')->name('lihat_laporanMingguan');
Route::get('/cetak_laporanMinggu', 'cLaporan@cetak_laporanMinggu')->name('cetak_laporanMinggu');
Route::post('/lihat_laporanMingguanDetail', 'cLaporan@lihat_laporanMingguanDetail')->name('lihat_laporanMingguanDetail');
Route::get('/cetak_laporanMingguDetail', 'cLaporan@cetak_laporanMingguDetail')->name('cetak_laporanMingguDetail');

Route::view('/form_laporanBulanan', 'laporan.form_laporanBulanan')->middleware(['auth'])->name('form_laporanBulanan');
Route::post('/lihat_laporanBulanan', 'cLaporan@lihat_laporanBulanan')->name('lihat_laporanBulanan');
Route::post('/lihat_laporanBulananDetail', 'cLaporan@lihat_laporanBulananDetail')->name('lihat_laporanBulananDetail');
Route::get('/cetak_laporanBulan', 'cLaporan@cetak_laporanBulan')->name('cetak_laporanBulan');
Route::get('/cetak_laporanBulanan', 'cLaporan@cetak_laporanBulanan')->name('cetak_laporanBulanan');

/* END Laporan */

/* Laporan laba rugi */
Route::view('/form_laporanLabaRugi', 'laporan.form_laporanLabaRugi')->name('form_laporanLabaRugi');
Route::post('/lihat_laporanLabaRugi', 'cLaporan@lihat_laporanLabaRugi')->name('lihat_laporanLabaRugi');
// Route::get('/detail_transaksi/{id}', 'cLaporan@detail_transaksi')->middleware(['auth', 'mAdmin'])->name('detail_transaksi');
Route::get('/cetak_laporanLabaRugi', 'cLaporan@cetak_laporanLabaRugi')->name('cetak_laporanLabaRugi');
/* END Laporan */



// Kelola Kas
Route::get('/kas-silaris', 'cKas@kelolaKas')->middleware(['auth'])->name('kelolaKas');
Route::post('/simpanKas', 'cKas@simpanKas')->middleware(['auth'])->name('simpanKas');
Route::post('/cetakKasBulanan', 'cKas@cetakKasBulanan')->middleware(['auth'])->name('cetakKasBulanan');
Route::get('/cetakKas/{id}', 'cKas@cetakKas')->middleware(['auth'])->name('cetakKas');
Route::get('/pageKas/{id}', 'cKas@pageKas')->middleware(['auth'])->name('pageKas');
Route::post('/simpanKelolaKas', 'cKas@simpanKelolaKas')->middleware(['auth'])->name('simpanKelolaKas');
    // Kelola Pemasukan Kas
    Route::post('/simpanPemasukanKas', 'cKas@simpanPemasukanKas')->middleware(['auth'])->name('simpanPemasukanKas');
    Route::delete('/hapusPemasukanKas/{id}', 'cKas@hapusPemasukanKas')->middleware(['auth'])->name('hapusPemasukanKas');
    // End Kelola Pemasukan Kas
    // Kelola Pengeluaran Kas
    Route::post('/simpanPengeluaranKas', 'cKas@simpanPengeluaranKas')->middleware(['auth'])->name('simpanPengeluaranKas');
    Route::delete('/hapusPengeluaranKas/{id}', 'cKas@hapusPengeluaranKas')->middleware(['auth'])->name('hapusPengeluaranKas');
    // End Kelola Pengeluaran Kas
// End Kelola Kas

// Prediksi Income
Route::get('/prediksi-silaris', 'PrediksiController@indexPrediksi')->middleware(['auth'])->name('indexPrediksi');
Route::post('/hitungPrediksi-silaris', 'PrediksiController@prediksiIncome')->middleware(['auth'])->name('prediksiIncome');
// Prediksi Income

// Printer Setting
Route::get('/setPrinter', 'cPrinter@getPrinter')->name('setPrinter');
// Route::post('/print-receipt', [cPrinter::class, 'printReceipt']);
// Route::get('/print-receipt', [cPrinter::class, 'printReceipt']);
Route::post('/print', 'cPrinter@print')->name('print');
// Printer Setting

/* gobiz */
Route::get('/sample_notifGobiz', 'cGobiz@sample_notifGobiz')->name('sample_notifGobiz');
/* end gobiz */

/* permohonan penghapusan akun */
Route::view('/permohonan_penghapusan_akun', 'files.permohonanHapusAkun')->name('hapus_akun');
Route::post('/simpan_permohonan_hapusAkun', 'cAkun@simpan_permohonan_hapusAkun')->name('simpan_permohonan_hapusAkun');
/* end permohonan penghapusan akun */

/* kebijakan privasi */
Route::view('/kebijakan_privasi', 'files.kebijakanPrivasi')->name('kebijakan_privasi');
/* end kebijakan privasi */

// Route::get('gojek/redirect', [GobizController::class, 'redirectToGobiz']);
// Route::get('gojek/callback', [GobizController::class, 'handleCallback']);
// Route::get('gojek/business', [GobizController::class, 'getBusinessInfo']);

Route::get('/gobiz/redirect', [GoBizController::class, 'redirectToGoBiz']);
Route::get('/gojek/callback', [GoBizController::class, 'callback']);

   // Setting
   Route::get('/setting-silaris', 'cSetting@settingSilaris')->middleware(['auth'])->name('settingSilaris');
   Route::post('/simpanSetting-silaris', 'cSetting@simpanSetting')->middleware(['auth'])->name('simpanSettingSilaris');
