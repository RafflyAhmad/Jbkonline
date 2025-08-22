<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMerkTahunWarnaStatusToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'merk')) {
                $table->string('merk')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'tahun')) {
                $table->string('tahun')->nullable()->after('merk');
            }
            if (!Schema::hasColumn('products', 'warna')) {
                $table->string('warna')->nullable()->after('tahun');
            }
            if (!Schema::hasColumn('products', 'status')) {
                $table->string('status')->nullable()->after('warna');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'merk')) {
                $table->dropColumn('merk');
            }
            if (Schema::hasColumn('products', 'tahun')) {
                $table->dropColumn('tahun');
            }
            if (Schema::hasColumn('products', 'warna')) {
                $table->dropColumn('warna');
            }
            if (Schema::hasColumn('products', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
}
