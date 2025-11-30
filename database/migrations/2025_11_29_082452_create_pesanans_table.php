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
    Schema::create('pesanans', function (Blueprint $table) {
        $table->id();
        $table->string('no_pesanan')->unique(); 
        $table->foreignId('pelanggan_id')->constrained('pelanggans')->onDelete('cascade');
        $table->string('nama_pesanan');
        $table->string('gambar')->nullable();
        $table->string('kategori');
        $table->date('tanggal_pesan');
        $table->date('tenggat_waktu');
        $table->integer('jumlah');
        $table->string('teknik_sablon');
        $table->string('warna_1')->nullable();
        $table->string('warna_2')->nullable();
        $table->string('warna_3')->nullable();
        $table->string('warna_4')->nullable();
        $table->string('warna_5')->nullable();
        $table->bigInteger('total_harga')->default(0); 
        $table->string('status_pembayaran')->default('Belum Bayar'); 
        $table->string('status_produksi')->default('Menunggu'); 
        $table->string('status_sampel')->default('Menunggu'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
