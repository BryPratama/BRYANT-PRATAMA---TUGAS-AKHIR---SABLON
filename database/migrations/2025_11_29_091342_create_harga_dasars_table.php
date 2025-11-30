<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('harga_dasars', function (Blueprint $table) {
        $table->id();
        $table->integer('kategori_kids')->default(0);
        $table->integer('kategori_teen')->default(0);
        $table->integer('kategori_adult')->default(0);
        $table->integer('listrik')->default(0);
        $table->integer('afdruk')->default(0);
        $table->integer('flock')->default(0);
        $table->integer('harga_tinta')->default(0);
        $table->integer('gaji_pegawai')->default(0); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harga_dasars');
    }
};
