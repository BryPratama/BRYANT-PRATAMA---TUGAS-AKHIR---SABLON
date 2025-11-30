<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HargaDasar extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_kids', 
        'kategori_teen', 
        'kategori_adult',
        'listrik', 
        'afdruk', 
        'flock', 
        'harga_tinta',
        'gaji_pegawai' 
    ];
}