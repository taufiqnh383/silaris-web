<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateUsersTable2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp')->after('name')->nullable()->default(NULL);
            $table->string('tgl_registrasi')->after('password')->nullable()->default(NULL);
            $table->string('tgl_aktivasi')->after('tgl_registrasi')->nullable()->default(NULL);
            $table->string('tgl_nonaktif')->after('tgl_aktivasi')->nullable()->default(NULL);
            $table->string('bukti_bayar')->after('tgl_nonaktif')->nullable()->default(NULL);
            $table->string('status_akun')->after('bukti_bayar')->nullable()->default(NULL);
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
