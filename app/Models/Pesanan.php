<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_pesanan',
        'pelanggan_id', 'nama_pesanan', 'gambar', 'kategori',
        'tanggal_pesan', 'tenggat_waktu', 'jumlah', 'teknik_sablon',
        'warna_1', 'warna_2', 'warna_3', 'warna_4', 'warna_5',
        'total_harga', 'status_pembayaran', 'status_produksi', 'status_sampel'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id');
    }

    public function sampel()
    {
        return $this->hasOne(Sampel::class, 'pesanan_id');
    }

    public function produksi()
    {
        return $this->hasOne(Produksi::class, 'pesanan_id');
    }
}