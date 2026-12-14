<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parkir extends Model

{
    //
    use HasFactory;

    protected $table = 'parkirs';
    protected $fillable = [
        'id_parkir',
        'gambar',
        'nomor_plat',
        'jenis_kendaraan',
        'nama_pemilik',
        'jam_masuk',
        'jam_keluar',
    ];
    protected $casts = [
     'jam_masuk' => 'datetime',
     'jam_keluar' => 'datetime'
     ];
}
