<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RukunWarga extends Model
{
    protected $fillable = [
        'nomor_rw',
        'nama_ketua'
    ];
    
    public function kartuKeluargas()
    {
        return $this->hasMany(KartuKeluarga::class, 'rukun_warga_id');
    }

    public function userRw()
    {
        return $this->hasOne(User::class);
    }
    public function riwayatKetua()
    {
        return $this->hasMany(RiwayatKetuaRw::class, 'rukun_warga_id')->latest();
    }
}
