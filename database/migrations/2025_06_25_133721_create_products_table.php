<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->unsignedBigInteger('category_id'); // FK
        $table->decimal('price', 12, 2);
        $table->string('foto')->nullable();
        $table->text('fotos')->nullable(); // untuk multiple images
        $table->text('deskripsi')->nullable();
        $table->string('transmisi')->nullable();
        $table->integer('odo')->nullable();
        $table->string('merk')->nullable();
        $table->year('tahun')->nullable();
        $table->string('warna')->nullable();
        $table->string('status')->nullable();
        $table->timestamps();

        $table->foreign('category_id')
              ->references('id')       // refer ke kolom `id` di tabel `category`
              ->on('category')
              ->onDelete('cascade')
              ->onUpdate('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
