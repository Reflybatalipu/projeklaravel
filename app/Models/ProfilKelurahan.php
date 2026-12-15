<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilKelurahan extends Model
{
    protected $table = 'profil_kelurahans';

    protected $fillable = [
        'nama_kelurahan', 'kecamatan', 'kabupaten_kota', 'alamat',
        'kode_pos', 'nama_lurah', 'telepon', 'email', 'visi', 'misi',
    ];
}