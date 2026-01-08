<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('no_arsip')->nullable()->after('nama_dokumen');
            $table->string('nip')->nullable()->after('no_arsip');
            $table->string('no_dokumen')->nullable()->after('nip');
        });
    }

    public function down()
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['no_arsip', 'nip', 'no_dokumen']);
        });
    }
};