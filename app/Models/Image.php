<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'kode_pesan',
        'slug',
        'foto_cover',
        'foto_footer',
        'gallery',
        'foto_mempelai_wanita',
        'foto_mempelai_pria',
        'soundtrack',
        'background',
        'bunga_atas_kiri',
        'bunga_atas_kanan',
        'bunga_tengah_kiri',
        'bunga_tengah_kanan',
        'bunga_bawah_kiri',
        'bunga_bawah_kanan',
    ];

    protected $casts = [
        'gallery' => 'array',
        'bunga_atas_kiri' => 'array',
        'bunga_atas_kanan' => 'array',
        'bunga_tengah_kiri' => 'array',
        'bunga_tengah_kanan' => 'array',
        'bunga_bawah_kiri' => 'array',
        'bunga_bawah_kanan' => 'array',
    ];
}
