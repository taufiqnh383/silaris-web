<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateProdukTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('produk', function (Blueprint $table) {
            $table->string('isian1')->after('nama_produk')->nullable()->default(NULL);
            $table->string('satuan1')->after('isian1')->nullable()->default(NULL);
            $table->string('isian2')->after('satuan1')->nullable()->default(NULL);
            $table->string('satuan2')->after('isian2')->nullable()->default(NULL);
            $table->string('isian3')->after('satuan2')->nullable()->default(NULL);
            $table->string('satuan3')->after('isian3')->nullable()->default(NULL);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
