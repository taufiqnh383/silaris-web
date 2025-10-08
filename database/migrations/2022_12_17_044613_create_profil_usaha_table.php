<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfilUsahaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profil_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('kode_usaha');
            $table->string('nama');
            $table->text('alamat');
            $table->text('kota');
            $table->string('telp')->nullable()->default(NULL);
            $table->string('gambar')->nullable()->default(NULL);
            $table->string('npwp')->nullable()->default(NULL);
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
        Schema::dropIfExists('profil_usaha');
    }
}
