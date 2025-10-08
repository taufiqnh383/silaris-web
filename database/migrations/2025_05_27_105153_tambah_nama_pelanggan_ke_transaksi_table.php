<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TambahNamaPelangganKeTransaksiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
     Schema::table('transaksi', function (Blueprint $table) {
            $table->string('nama_pelanggan')->nullable()->after('service_charge'); // kolom nullable dan setelah 'charge'
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
         Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn('nama_pelanggan'); // rollback
        });
    }
}
