<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Kolom sudah ada, baris berikut dinonaktifkan agar migrasi tidak error
        // Schema::table('products', function (Blueprint $table) {
        //     $table->string('transmisi')->nullable();
        //     $table->integer('odo')->nullable();
        //     $table->text('deskripsi')->nullable();
        // });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['transmisi', 'odo', 'deskripsi']);
        });
    }
};
