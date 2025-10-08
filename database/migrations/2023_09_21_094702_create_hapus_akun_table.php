<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHapusAkunTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hapus_akun', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengguna');
            $table->string('nama_pemilik');
            $table->string('nama_usaha');
            $table->string('email');
            $table->string('telp');
            $table->string('alasan')->nullable()->default(NULL);
            $table->string('tgl_nonaktif')->nullable()->default(NULL);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hapus_akun');
    }
}
