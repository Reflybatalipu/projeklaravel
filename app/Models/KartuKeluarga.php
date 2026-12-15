<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    protected $table = 'kartu_keluargas';
    protected $fillable = [
        'user_id',
        'rukun_warga_id',
        'no_kk',
        'alamat'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rw()
    {
        return $this->belongsTo(RukunWarga::class, 'rukun_warga_id');
    }

    public function penduduks()
    {
        return $this->hasMany(Penduduk::class);
    }

    public function anggotaAktif()
    {
        return $this->penduduks()->where('status_kependudukan', 'aktif');
    }

    public function kepala()
    {
        return $this->hasOne(Penduduk::class)
            ->where('hubungan_keluarga', 'Kepala Keluarga')
            ->where('status_kependudukan', 'aktif');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
