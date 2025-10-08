<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengguna');
            $table->string('kategori_produk');
            $table->string('kode_produk');
            $table->string('nama_produk');
            $table->string('harga_produk');
            $table->string('gambar_produk')->nullable()->default(NULL);
            $table->string('diskon')->nullable()->default(NULL);
            $table->text('varian')->nullable()->default(NULL);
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
        Schema::dropIfExists('produk');
    }
}
