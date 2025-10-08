<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBahanBaku3Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('bahan_baku', function (Blueprint $table) {
            $table->string('jumlah1')->after('nama')->nullable()->default(NULL);
            $table->string('satuan1')->after('jumlah1')->nullable()->default(NULL);
            $table->string('jumlah2')->after('satuan1')->nullable()->default(NULL);
            $table->string('satuan2')->after('jumlah2')->nullable()->default(NULL);
            $table->string('jumlah3')->after('satuan2')->nullable()->default(NULL);
            $table->string('satuan3')->after('jumlah3')->nullable()->default(NULL);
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
